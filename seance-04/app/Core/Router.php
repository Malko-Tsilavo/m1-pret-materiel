<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $route, $action]) {
            preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $route, $correspondances);

            $parametres = $correspondances[1];

            foreach ($parametres as $parametre) {
                $route = str_replace('{' . $parametre . '}', '([^/]+)', $route);
            }

            $motif = '#^' . $route . '$#';

            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }

            $chemin_connu = true;

            if ($methode_route !== $requete->methode()) {
                continue;
            }

            [$classe, $methode_controleur] = $action;

            $controleur = new $classe($requete);

            array_shift($trouve);
            $controleur->$methode_controleur(...array_map('rawurldecode', $trouve));

            return;
        }

        $this->erreur(
            $chemin_connu ? 405 : 404,
            $chemin_connu ? 'Méthode non autorisée.' : 'Page introuvable.'
        );
    }

    private function erreur(int $code, string $message): void
    {
        http_response_code($code);

        $titre = match ($code) {
            404 => 'Page introuvable',
            405 => 'Méthode non autorisée',
            default => 'Une erreur est survenue'
        };

        $chemin = '/';

        ob_start();
        require RACINE . '/app/Views/erreur.php';
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }
}
