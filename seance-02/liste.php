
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
<?php
    require __DIR__ . '/inc/db.php';

    $pdo         = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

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
        <h2 class="mb-4">Équipements</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($equipements)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">
                    Aucun équipement
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?php echo e($eq['reference']) ?></td>
                        <td><?php echo e($eq['designation']) ?></td>
                        <td>
                            <?php
                                if ($eq['etat'] === 'Disponible') {
                                    $couleur = 'bg-success';
                                } elseif ($eq['etat'] === 'Prêté') {
                                    $couleur = 'bg-warning';
                                } elseif ($eq['etat'] === 'En panne') {
                                    $couleur = 'bg-danger';
                                } else {
                                    $couleur = 'bg-secondary';
                                }
                            ?>

                            <span class="badge <?php echo $couleur ?>">
                                <?php echo e($eq['etat']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                            href="detail.php?id=<?php echo (int) $eq['id'] ?>">
                            Voir
                            </a>
                        </td>
                    </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                </tbody>
            </table>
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