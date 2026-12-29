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
    echo $code . ' - ' . $message;
    exit;
}