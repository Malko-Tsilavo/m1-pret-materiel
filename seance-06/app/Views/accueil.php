<div class="text-center mb-5">
    <h1>Prêt de matériel modif</h1>
    <p class="lead">Suivez les équipements, leur disponibilité et les prêts en cours.</p>
    <a class="btn btn-primary" href="<?= e(url('/equipements')) ?>">Voir les équipements</a>
    <a class="btn btn-outline-primary" href="<?= e(url('/prets/nouveau')) ?>">Enregistrer un prêt</a>
</div>

<div class="row g-3 text-center">
    <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Total</div><div class="display-6"><?= (int) $total ?></div></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Disponibles</div><div class="display-6 text-success"><?= (int) $disponibles ?></div></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Prêtés</div><div class="display-6 text-warning"><?= (int) $pretes ?></div></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">En panne</div><div class="display-6 text-danger"><?= (int) $pannes ?></div></div></div></div>
</div>
