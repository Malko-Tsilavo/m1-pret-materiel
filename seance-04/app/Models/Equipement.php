<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

     public static function tous(string $recherche = ''): array
    {
        $pdo = Database::connexion();

        if (trim($recherche) !== '') {
            $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference ASC');
            $stmt->execute([':recherche' => '%' . trim($recherche) . '%']);
        } else {
            $stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference ASC');
        }

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = :etat ORDER BY reference ASC");
        $stmt->execute([':etat' => 'Disponible']);
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = :etat");
        $stmt->execute([':id' => $id, ':etat' => 'Disponible']);
        return (int) $stmt->fetchColumn();
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        $resultats = $stmt->fetchAll();
        $decompte = [];

        foreach ($resultats as $resultat) {
            $decompte[$resultat['etat']] = (int) $resultat['nombre'];
        }

        return $decompte;
    }
}
