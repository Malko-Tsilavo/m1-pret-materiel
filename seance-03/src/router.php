
<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $route, $action]) {
        preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $route, $correspondances);

        $parametres = $correspondances[1];

        foreach ($parametres as $parametre) {
            $route = str_replace('{' . $parametre . '}', '([^/]+)', $route);
        }

        $motif = '#^' . $route . '$#';

        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }

        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('rawurldecode', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }

    erreur(404, 'Page introuvable.');
}
