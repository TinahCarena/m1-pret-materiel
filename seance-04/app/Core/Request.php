<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    public function chemin(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $chemin = parse_url($uri, PHP_URL_PATH) ?: '/';

        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        return trim($_GET[$cle] ?? '');
    }

    public function post(string $cle): string
    {
        return trim($_POST[$cle] ?? '');
    }
}