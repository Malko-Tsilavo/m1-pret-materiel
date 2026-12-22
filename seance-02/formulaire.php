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
                <a class="navbar-brand" href="index.html">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="liste.html">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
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

                <form action="#" method="post">
                    <div class="mb-3">
                        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                        <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="equipement" class="form-label">Équipement</label>
                        <select class="form-select" id="equipement" name="equipement" required>
                            <option value="">Choisir un équipement</option>
                            <option value="VP-001">Vidéoprojecteur</option>
                            <option value="VP-002">Caméra</option>
                            <option value="VP-003">Batterie d'alimentation</option>
                            <option value="VP-004">Disque de stockage</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="date_sortie" class="form-label">Date de sortie</label>
                            <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label for="date_retour" class="form-label">Retour prévu</label>
                            <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="remarques" class="form-label">Remarques</label>
                        <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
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