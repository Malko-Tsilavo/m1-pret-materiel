<?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $q = trim($_GET['q'] ?? '');
    $etat = trim($_GET['etat'] ?? '');
    $param = [];
    $sql = 'SELECT * FROM equipements';
    $conditions = [];

    if ($q !== '') {
        $conditions[] = 'designation LIKE ?';
        $param[] = '%' . $q . '%';
    }

    if ($etat !== '') {
        $conditions[] = 'etat = ?';
        $param[] = $etat;
    }

    if (!empty($conditions)) {
        $sql .= ' WHERE ' . join(' AND ', $conditions);
    }

    $sql .= ' ORDER BY reference';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($param);
    $equipements = $stmt->fetchAll();
$pageActive = 'liste'; $titrePage = 'Équipements | Prêt de matériel'; include __DIR__ . '/inc/header.php'; ?>

    <main class="container mt-5">
        <h2 class="mb-4">Équipements</h2>

        <form method="GET" action="liste.php" class="mb-4">
            <div class="d-flex row">
                <div class="col-md-6">
                    <input type="search" name="q" class="form-control" placeholder="Rechercher un équipement..." value="<?= e($q) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <select class="form-select" id="etat" name="etat" required>
                        <option value="Disponible" <?= $etat === 'Disponible' ?>>Disponible</option>
                        <option value="Prêté" <?= $etat === 'Prêté' ?>>Prêté</option>
                        <option value="En panne" <?= $etat === 'En panne' ?>>En panne</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>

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
