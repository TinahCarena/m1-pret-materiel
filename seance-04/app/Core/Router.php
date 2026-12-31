<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, $action]) {
            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }

            $cheminConnu = true;

            if ($methodeRoute !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);
            $parametres = array_map('intval', $trouve);

            [$classe, $methode] = $action;

            $controleur = new $classe($requete);
            $controleur->$methode(...$parametres);

            return;
        }

        $controleur = new Controller($requete);

        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }

        $controleur->erreur(404, 'Page introuvable.');
    }
}