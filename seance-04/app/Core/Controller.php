<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees, EXTR_SKIP);
        $chemin = $this->requete->chemin();
        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $destination): never
    {
        header('Location: ' . url($destination));
        exit;
    }

    protected function erreur(int $code, string $message): never
    {
        http_response_code($code);

        $titre = match ($code) {
            404 => 'Page introuvable',
            405 => 'Méthode non autorisée',
            default => 'Une erreur est survenue'
        };

        $this->vue('erreur', [
            'code' => $code,
            'message' => $message
        ], $titre . ' — ' . $code);

        exit;
    }
}
