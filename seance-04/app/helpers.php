<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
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

function chemin_courant(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $chemin = parse_url($uri, PHP_URL_PATH) ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}