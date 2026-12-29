<?php
namespace App\Core;

use flight\Engine;

class View
{
    public function __construct(private Engine $app)
    {
    }

    public function afficher(string $vue, array $donnees = [], string $titre = ''): void
    {
        ob_start();
        $this->app->render($vue, $donnees);
        $contenu = ob_get_clean();

        $this->app->render('layout', [
            'contenu' => $contenu,
            'titre' => $titre
        ]);
    }
}