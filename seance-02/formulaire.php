
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$donnees = [
    'emprunteur' => '',
    'email' => '',
    'equipement' => '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques' => ''
];

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($donnees as $champ => $valeur) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($donnees['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if ($donnees['date_sortie'] === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }

    if ($donnees['date_retour'] === '') {
        $erreurs[] = "La date de retour est obligatoire.";
    }

    $dateSortie = DateTime::createFromFormat('!Y-m-d', $donnees['date_sortie']);
    $dateRetour = DateTime::createFromFormat('!Y-m-d', $donnees['date_retour']);

    if ($donnees['date_sortie'] !== '' && (!$dateSortie || $dateSortie->format('Y-m-d') !== $donnees['date_sortie'])) {
        $erreurs[] = "La date de sortie est invalide.";
    }

    if ($donnees['date_retour'] !== '' && (!$dateRetour || $dateRetour->format('Y-m-d') !== $donnees['date_retour'])) {
        $erreurs[] = "La date de retour est invalide.";
    }

    if ($dateSortie && $dateRetour && $dateRetour < $dateSortie) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    $idEquipement = filter_var($donnees['equipement'], FILTER_VALIDATE_INT);

    if ($idEquipement === false || $idEquipement <= 0) {
        $erreurs[] = "Veuillez sélectionner un équipement valide.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $stmt->execute([$idEquipement]);

        if (!$stmt->fetch()) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $stmt->execute([$idEquipement]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException("Cet équipement n'est plus disponible.");
            }

            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $idEquipement,
                $donnees['emprunteur'],
                $donnees['email'],
                $donnees['date_sortie'],
                $donnees['date_retour'],
                $donnees['remarques'] !== '' ? $donnees['remarques'] : null
            ]);

            $pdo->commit();

            header('Location: liste.php');
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = $e instanceof RuntimeException ? $e->getMessage() : "Une erreur est survenue lors de l'enregistrement.";
        }
    }
}

$equipementPreselectionne = filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipementPreselectionne = (int) $donnees['equipement'];
} elseif ($equipementPreselectionne === false || $equipementPreselectionne === null || $equipementPreselectionne <= 0) {
    $equipementPreselectionne = 0;
}

$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                        </li>
                        <li class="nav-item mt-2">
                            <button class="btn btn-outline-light btn-sm" id="themeToggle">Mode sombre</button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <h2 class="mb-4">Nouveau prêt</h2>

                <?php if (!empty($erreurs)): ?>
                    <div class="alert alert-danger">
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($erreurs as $erreur): ?>
                                <li><?= e($erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="formulaire.php" method="post">
                    <div class="mb-3">
                        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($donnees['emprunteur']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($donnees['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="equipement" class="form-label">Équipement</label>
                        <select class="form-select" id="equipement" name="equipement" required>
                            <option value="">Choisir un équipement</option>
                            <?php foreach ($equipements as $eq): ?>
                                <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $equipementPreselectionne ? 'selected' : '' ?>>
                                    <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="date_sortie" class="form-label">Date de sortie</label>
                            <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($donnees['date_sortie']) ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label for="date_retour" class="form-label">Retour prévu</label>
                            <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($donnees['date_retour']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="remarques" class="form-label">Remarques</label>
                        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($donnees['remarques']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
                </form>
            </div>
        </div>
    </main>

    <footer class="border-top text-center py-3">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

    <script>
        const toggle = document.getElementById('themeToggle');
        const body = document.body;

        toggle.addEventListener('click', () => {
            if (body.getAttribute('data-bs-theme') === 'dark') {
                body.setAttribute('data-bs-theme', 'light');
                toggle.textContent = 'Mode sombre';
            } else {
                body.setAttribute('data-bs-theme', 'dark');
                toggle.textContent = 'Mode clair';
            }
        });
    </script>
</body>

</html>
