<?php
require_once __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');
Flight::set('flight.debug', true);

require RACINE . '/config/routes.php';

Flight::map('notFound', function () {
    http_response_code(404);

    ob_start();
    Flight::render('erreur', [
        'code' => 404,
        'message' => 'Page introuvable'
    ]);
    $contenu = ob_get_clean();

    Flight::render('layout', [
        'contenu' => $contenu,
        'titre' => 'Page introuvable'
    ]);
});

Flight::start();