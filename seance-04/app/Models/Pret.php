<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (empty($valeurs['emprunteur'])) {
            $erreurs[] = "Le nom de l'emprunteur est requis.";
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Adresse e-mail invalide.";
        }

        if (empty($valeurs['date_sortie']) || empty($valeurs['date_retour'])) {
            $erreurs[] = "Les dates de sortie et de retour sont requises.";
        }

        if (
            !empty($valeurs['date_sortie'])
            && !empty($valeurs['date_retour'])
            && $valeurs['date_retour'] < $valeurs['date_sortie']
        ) {
            $erreurs[] = "La date de retour ne peut pas être avant la date de sortie.";
        }

        if (
            !empty($valeurs['date_sortie'])
            && !empty($valeurs['date_retour'])
            && $valeurs['date_retour'] > $valeurs['date_sortie']
            && (strtotime($valeurs['date_retour']) - strtotime($valeurs['date_sortie'])) > 14 * 86400
        ) {
            $erreurs[] = "La durée du prêt ne peut pas dépasser 14 jours.";
        }

        if (empty($valeurs['equipement'])) {
            $erreurs[] = "Veuillez sélectionner un équipement.";
        } elseif (!Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                    equipement_id, emprunteur, email,
                    date_sortie, date_retour_prevue, remarques
                ) VALUES (
                    :equipement_id, :emprunteur, :email,
                    :date_sortie, :date_retour_prevue, :remarques
                )'
            );

            $stmt->execute([
                'equipement_id' => $valeurs['equipement'],
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour_prevue' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques'],
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute(['id' => $valeurs['equipement']]);

            if ($stmt->rowCount() !== 1) {
                throw new \RuntimeException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function rendre(int $id): ?array
    {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $pret = $stmt->fetch();

        if (!$pret) {
            return null;
        }

        if ($pret['date_retour_effective'] !== null) {
            return $pret;
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE prets
                 SET date_retour_effective = :date_retour
                 WHERE id = :id AND date_retour_effective IS NULL'
            );

            $stmt->execute([
                'date_retour' => date('Y-m-d'),
                'id' => $id,
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new \RuntimeException('Le retour a déjà été enregistré.');
            }

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Disponible'
                 WHERE id = :equipement_id"
            );

            $stmt->execute([
                'equipement_id' => $pret['equipement_id'],
            ]);

            $pdo->commit();

            return $pret;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}