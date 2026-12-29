<h2 class="mb-4">Prêts en retard</h2>

<p class="text-muted">Prêts non rendus dont la limite de 14 jours après l’emprunt est dépassée.</p>

<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Équipement</th>
                <th>Emprunteur</th>
                <th>E-mail</th>
                <th>Date de sortie</th>
                <th>Limite des 14 jours</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($prets === []): ?>
            <tr><td colspan="5" class="text-center text-muted">Aucun prêt en retard</td></tr>
        <?php else: ?>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><?= e($pret['reference']) ?> - <?= e($pret['designation']) ?></td>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['email']) ?></td>
                    <td><?= e($pret['date_sortie']) ?></td>
                    <td><?= e($pret['date_limite']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
