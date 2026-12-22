
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(404);
    exit('Erreur 404 : Ã©quipement introuvable.');
}

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

if (!$equipement) {
    http_response_code(404);
    exit('Erreur 404 : Ã©quipement introuvable.');
}

$stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$stmt->execute([$id]);
$prets = $stmt->fetchAll();

if ($equipement['etat'] === 'Disponible') {
    $couleur = 'bg-success';
} elseif ($equipement['etat'] === 'PrÃªtÃ©') {
    $couleur = 'bg-warning text-dark';
} elseif ($equipement['etat'] === 'En panne') {
    $couleur = 'bg-danger';
} else {
    $couleur = 'bg-secondary';
}
?>
<?php $pageActive = 'detail'; $titrePage = 'DÃ©tail Ã©quipement | PrÃªt de matÃ©riel'; include __DIR__ . '/inc/header.php'; ?>

    <main class="container mt-5">
        <a href="liste.php" class="text-decoration-none mb-3 d-inline-block">â† Retour Ã  la liste</a>

        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <h2 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> Â· <?= e($equipement['designation']) ?></h2>
                    <span class="badge <?= $couleur ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-3" <?= $equipement['etat'] !== 'Disponible' ? 'hidden' : '' ?>>Emprunter</a>
            </div>
        </div>

        <h3 class="h5 mb-3">Historique des prÃªts</h3>

        <?php if (empty($prets)): ?>
            <div class="alert alert-info">Aucun prÃªt enregistrÃ© pour cet Ã©quipement.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Date dÃ©but emprunt</th>
                            <th scope="col">Date retour prÃ©vu</th>
                            <th scope="col">Date retour effective</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prets as $pret): ?>
                            <tr>
                                <td><?= e($pret['emprunteur']) ?></td>
                                <td><?= e($pret['date_sortie']) ?></td>
                                <td><?= e($pret['date_retour_prevue']) ?></td>
                                <td><?= $pret['date_retour_effective'] ? e($pret['date_retour_effective']) : 'Non retournÃ©' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/inc/footer.php'; ?>
