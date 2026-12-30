
<?php
$pageActive = '';
$chemin = Flight::request()->url;

if ($chemin === '/') {
    $pageActive = 'accueil';
} elseif ($chemin === '/equipements') {
    $pageActive = 'liste';
} elseif (preg_match('#^/equipements/(\d+)$#', $chemin)) {
    $pageActive = 'detail';
} elseif ($chemin === '/prets/nouveau') {
    $pageActive = 'formulaire';
} elseif ($chemin === '/prets/retards') {
    $pageActive = 'retards';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre !== '' ? $titre : NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('/')) ?>">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>" <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?> href="<?= e(url('/')) ?>">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($pageActive, ['liste', 'detail'], true) ? 'active' : '' ?>" href="<?= e(url('equipements')) ?>">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>" <?= $pageActive === 'formulaire' ? 'aria-current="page"' : '' ?> href="<?= e(url('prets/nouveau')) ?>">Nouveau prêt</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'retards' ? 'active' : '' ?>" <?= $pageActive === 'retards' ? 'aria-current="page"' : '' ?> href="<?= e(url('prets/retards')) ?>">Prêts en retard</a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0 ms-lg-3">
                        <button class="btn btn-outline-light btn-sm" id="themeToggle" type="button">Mode sombre</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container mt-5">
    <?= $contenu ?>
</main>

<script>
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const body = document.body;
            const dark = body.getAttribute('data-bs-theme') === 'dark';
            body.setAttribute('data-bs-theme', dark ? 'light' : 'dark');
            themeToggle.textContent = dark ? 'Mode sombre' : 'Mode clair';
        });
    }
</script>

<footer class="border-top text-center text-muted py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
