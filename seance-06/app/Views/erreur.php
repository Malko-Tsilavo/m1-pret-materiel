<section class="text-center py-5" role="alert">
    <p class="display-1 fw-bold text-muted mb-0"><?= (int) $code ?></p>
    <h1 class="h3 mb-3"><?= e($message) ?></h1>
    <p class="text-muted mb-4">
        <?php if ($code === 404): ?>
            La page ou la fiche demandée est introuvable.
        <?php else: ?>
            La requête n’a pas pu être traitée.
        <?php endif; ?>
    </p>
    <a href="<?= e(url('/')) ?>" class="btn btn-primary">Retour à l’accueil</a>
</section>
