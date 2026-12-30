
<?php
use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$fichierTemporaire = __DIR__ . '/pret-tests.sqlite';
define('DB_FILE', $fichierTemporaire);

require __DIR__ . '/../config/config.php';
 require __DIR__ . '/../vendor/autoload.php';

$reussite = true;

function verifier(bool $condition, string $message): void
{
    global $reussite;

    if ($condition) {
        echo "[OK] $message\n";
    } else {
        echo "[ÉCHEC] $message\n";
        $reussite = false;
    }
}

try {
    $pdo = Database::connexion();

    $schema = file_get_contents(RACINE . '/schema.sql');

    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }

    $pdo->exec($schema);

    echo "=== Tests des modèles ===\n\n";

    verifier(count(Equipement::tous()) === 4, 'tous() retourne tous les équipements');

    verifier(count(Equipement::tous('Vidéoprojecteur')) === 1, 'tous() filtre les équipements par recherche');

    $equipement = Equipement::trouver(1);

    verifier(is_array($equipement) && $equipement['reference'] === 'VP-001', 'trouver() retourne un équipement existant');

    verifier(Equipement::trouver(9999) === false, 'trouver() retourne false pour un identifiant inexistant');

    verifier(count(Equipement::disponibles()) === 2, 'disponibles() retourne uniquement les équipements disponibles');

    $valeurs = [
        'equipement_id' => '3',
        'emprunteur' => 'Test Emprunteur',
        'email' => 'test@example.com',
        'date_sortie' => '2026-12-28',
        'date_retour_prevue' => '2026-12-30',
        'remarques' => 'Test automatique'
    ];

    verifier(Pret::valider($valeurs) === [], 'valider() accepte un prêt valide');

    $valeursInvalides = $valeurs;
    $valeursInvalides['email'] = 'adresse-invalide';

    $erreurs = Pret::valider($valeursInvalides);

    verifier(isset($erreurs['email']), 'valider() refuse une adresse e-mail invalide');

    $valeursPretees = $valeurs;
    $valeursPretees['equipement_id'] = '2';

    $erreurs = Pret::valider($valeursPretees);

    verifier(isset($erreurs['equipement_id']), 'valider() refuse un équipement déjà prêté');

    // Pret::enregistrer()
    $enregistrement = Pret::enregistrer($valeurs);

    verifier($enregistrement === true, 'enregistrer() crée un prêt');

    $idPret = (int) $pdo->lastInsertId();

    $equipement = Equipement::trouver(3);

    verifier($equipement['etat'] === 'Prêté', 'enregistrer() change l’état de l’équipement en Prêté');

} catch (Throwable $exception) {
    $reussite = false;
    echo "\n[ERREUR] " . $exception->getMessage() . "\n";
} finally {
    if (is_file($fichierTemporaire)) {
        unlink($fichierTemporaire);
    }
}

echo "\n";
echo $reussite ? "Tous les tests sont réussis.\n" : "Certains tests ont échoué.\n";

exit($reussite ? 0 : 1);
