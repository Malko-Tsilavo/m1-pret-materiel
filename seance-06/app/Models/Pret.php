<?php
namespace App\Models;

use App\Core\Database;
use DateTimeImmutable;
use Throwable;

class Pret
{
    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            "SELECT p.*, e.reference, e.designation,
                    date(p.date_sortie, '+14 days') AS date_limite
             FROM prets p
             JOIN equipements e ON e.id = p.equipement_id
             WHERE p.date_retour_effective IS NULL
               AND date(p.date_sortie, '+14 days') < :aujourdhui
             ORDER BY date_limite ASC, p.id ASC"
        );
        $stmt->execute([':aujourdhui' => (new DateTimeImmutable('today'))->format('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function deEquipement(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id AND date_retour_effective IS NULL ORDER BY id DESC LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ((int) ($valeurs['equipement_id'] ?? 0) <= 0) {
            $erreurs['equipement_id'] = 'Veuillez sélectionner un équipement.';
        } elseif (!Equipement::estDisponible((int) $valeurs['equipement_id'])) {
            $erreurs['equipement_id'] = 'Cet équipement n’est pas disponible.';
        }

        if (trim($valeurs['emprunteur'] ?? '') === '') {
            $erreurs['emprunteur'] = 'Le nom de l’emprunteur est obligatoire.';
        }

        if (!filter_var($valeurs['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Adresse e-mail invalide.';
        }

        $dateSortie = self::dateValide($valeurs['date_sortie'] ?? '');
        $dateRetour = self::dateValide($valeurs['date_retour_prevue'] ?? '');

        if (!$dateSortie) {
            $erreurs['date_sortie'] = 'Date de sortie invalide.';
        }

        if (!$dateRetour) {
            $erreurs['date_retour_prevue'] = 'Date de retour prévue invalide.';
        } elseif ($dateSortie && $dateRetour < $dateSortie) {
            $erreurs['date_retour_prevue'] = 'La date de retour doit être postérieure ou égale à la date de sortie.';
        } elseif ($dateSortie && $dateSortie->diff($dateRetour)->days > 14) {
            $erreurs['date_retour_prevue'] = 'La durée d’un prêt ne peut pas dépasser 14 jours.';
        }

        return $erreurs;
    }

    private static function dateValide(string $date): ?DateTimeImmutable
    {
        $resultat = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if (!$resultat || $resultat->format('Y-m-d') !== $date) {
            return null;
        }

        return $resultat;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
            $stmt->execute([':id' => (int) $valeurs['equipement_id']]);

            if ($stmt->fetchColumn() !== 'Disponible') {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)');

            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement_id'],
                ':emprunteur' => trim($valeurs['emprunteur']),
                ':email' => trim($valeurs['email']),
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour_prevue'],
                ':remarques' => trim($valeurs['remarques'] ?? '') ?: null
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $stmt->execute([':id' => (int) $valeurs['equipement_id']]);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    
    public static function pourEquipement(int $equipementId): array
    {
        $pdo = Database::connexion();

        $sql = 'SELECT *
                FROM prets
                WHERE equipement_id = :equipement_id
                ORDER BY date_sortie DESC';

        $requete = $pdo->prepare($sql);
        $requete->execute(['equipement_id' => $equipementId]);

        return $requete->fetchAll();
    }
}

?>
