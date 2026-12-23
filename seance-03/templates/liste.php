<h2 class="mb-4">Équipements</h2>

<form method="get" action="<?= e(url('/equipements')) ?>" class="mb-4">
    <div class="row g-3">
        <div class="col-md-6">
            <input type="search" name="q" class="form-control" placeholder="Rechercher un équipement..." value="<?= e($q) ?>">
        </div>
        <div class="col-md-4">
            <select class="form-select" name="etat">
                <option value="">Tous les états</option>
                <?php foreach (['Disponible', 'Prêté', 'En panne'] as $optionEtat): ?>
                    <option value="<?= e($optionEtat) ?>" <?= $etat === $optionEtat ? 'selected' : '' ?>><?= e($optionEtat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Rechercher</button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php if ($equipements === []): ?>
            <tr><td colspan="4" class="text-center text-muted">Aucun équipement</td></tr>
        <?php else: ?>
            <?php foreach ($equipements as $eq): ?>
                <?php $couleur = match ($eq['etat']) { 'Disponible' => 'bg-success', 'Prêté' => 'bg-warning text-dark', 'En panne' => 'bg-danger', default => 'bg-secondary' }; ?>
                <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td><span class="badge <?= $couleur ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
