
<?php
    require __DIR__ . '/inc/db.php';

    $pdo         = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<?php $pageActive = 'liste'; $titrePage = 'Équipements | Prêt de matériel'; include __DIR__ . '/inc/header.php'; ?>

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


    <?php include __DIR__ . '/inc/footer.php'; ?>
