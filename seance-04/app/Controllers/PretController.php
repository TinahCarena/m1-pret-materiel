<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Throwable;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'equipementSelectionne' => $this->requete->get('equipement'),
            'erreurs' => [],
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipement' => $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if (empty($erreurs)) {
            try {
                Pret::enregistrer($valeurs);

                $_SESSION['message'] = 'Prêt enregistré';

                $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
            } catch (Throwable $e) {
                $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
            }
        }

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'equipementSelectionne' => $valeurs['equipement'],
            'emprunteur' => $valeurs['emprunteur'],
            'email' => $valeurs['email'],
            'date_sortie' => $valeurs['date_sortie'],
            'date_retour' => $valeurs['date_retour'],
            'remarques' => $valeurs['remarques'],
            'erreurs' => $erreurs,
        ]);
    }

    public function retour(int $id): void
    {
        try {
            $pret = Pret::rendre($id);

            if (!$pret) {
                $this->erreur(404, 'Prêt introuvable.');
                return;
            }

            $_SESSION['message'] = 'Retour du matériel enregistré';

            $this->rediriger('/equipements/' . (int) $pret['equipement_id']);
        } catch (Throwable $e) {
            $this->erreur(500, 'Une erreur est survenue lors du retour du matériel.');
        }
    }
}