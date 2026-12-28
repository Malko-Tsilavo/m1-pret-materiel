<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $destination): never
{
    header('Location: ' . url($destination));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    $titre = match ($code) {
        404 => 'Page introuvable',
        405 => 'Méthode non autorisée',
        default => 'Une erreur est survenue'
    };

    vue('erreur', [
        'code' => $code,
        'message' => $message
    ], $titre . ' — ' . $code);
    exit;
}
