
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(404);
    exit('Erreur 404 : équipement introuvable.');
}

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

if (!$equipement) {
    http_response_code(404);
    exit('Erreur 404 : équipement introuvable.');
}

$stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$stmt->execute([$id]);
$prets = $stmt->fetchAll();

if ($equipement['etat'] === 'Disponible') {
    $couleur = 'bg-success';
} elseif ($equipement['etat'] === 'Prêté') {
    $couleur = 'bg-warning text-dark';
} elseif ($equipement['etat'] === 'En panne') {
    $couleur = 'bg-danger';
} else {
    $couleur = 'bg-secondary';
}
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
                            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                        </li>
                        <li class="nav-item mt-2">
                            <button class="btn btn-outline-light btn-sm" id="themeToggle">Mode sombre</button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-5">
        <a href="liste.php" class="text-decoration-none mb-3 d-inline-block">← Retour à la liste</a>

        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <h2 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
                    <span class="badge <?= $couleur ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-3" <?= $equipement['etat'] !== 'Disponible' ? 'hidden' : '' ?>>Emprunter</a>
            </div>
        </div>

        <h3 class="h5 mb-3">Historique des prêts</h3>

        <?php if (empty($prets)): ?>
            <div class="alert alert-info">Aucun prêt enregistré pour cet équipement.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Date début emprunt</th>
                            <th scope="col">Date retour prévu</th>
                            <th scope="col">Date retour effective</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prets as $pret): ?>
                            <tr>
                                <td><?= e($pret['emprunteur']) ?></td>
                                <td><?= e($pret['date_sortie']) ?></td>
                                <td><?= e($pret['date_retour_prevue']) ?></td>
                                <td><?= $pret['date_retour_effective'] ? e($pret['date_retour_effective']) : 'Non retourné' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <footer class="border-top text-center text-muted py-3">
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
