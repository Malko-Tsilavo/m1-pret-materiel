<a href="<?= e(url('/equipements')) ?>" class="text-decoration-none mb-3 d-inline-block">← Retour à la liste</a>

<?php $couleur = match ($equipement['etat']) { 'Disponible' => 'bg-success', 'Prêté' => 'bg-warning text-dark', 'En panne' => 'bg-danger', default => 'bg-secondary' }; ?>
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center gap-2">
            <h2 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge <?= $couleur ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>" class="btn btn-primary mt-3">Emprunter</a>
        <?php endif; ?>
    </div>
</div>

<h3 class="h5 mb-3">Historique des prêts</h3>
<?php if ($prets === []): ?>
    <div class="alert alert-info">Aucun prêt enregistré pour cet équipement.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead><tr><th>Nom</th><th>Date de sortie</th><th>Retour prévu</th><th>Retour effectif</th></tr></thead>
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
