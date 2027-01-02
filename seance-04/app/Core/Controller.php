<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

   protected function vue(string $nom, array $donnees = []): void
    {
        extract($donnees);

        ob_start();
        require __DIR__ . '/../Views/' . $nom . '.php';
        $contenu = ob_get_clean();

        $titre = $titre ?? NOM_APPLICATION;

        require __DIR__ . '/../Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . $chemin);
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);

        $this->vue('erreur', [
            'code' => $code,
            'message' => $message,
        ]);
    }

    protected function json(array $donnees, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);

        exit;
    }
}