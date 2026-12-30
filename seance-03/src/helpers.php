<?php
function chemin_courant(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $chemin = parse_url($uri, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'code' => $code,
        'message' => $message,
    ], 'Erreur ' . $code);

    exit;
}

function url(string $chemin): string
{
    return $chemin;
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        default => 'secondary',
    };
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}