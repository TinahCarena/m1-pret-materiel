<?php

function action_accueil(): void
{
    $pdo = connecter();

    $stmt = $pdo->query(
        'SELECT etat, COUNT(*) AS total
         FROM equipements
         GROUP BY etat'
    );

    $statistiques = $stmt->fetchAll();

    vue('accueil', [
        'statistiques' => $statistiques,
    ], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = $_GET['q'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT * FROM equipements
         WHERE designation LIKE :recherche
         ORDER BY reference'
    );

    $stmt->execute([
        'recherche' => '%' . $q . '%'
    ]);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
    ], 'Liste des équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        'SELECT * FROM equipements WHERE id = :id'
    );

    $stmt->execute(['id' => $id]);

    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM prets
         WHERE equipement_id = :equipement_id
         ORDER BY date_sortie DESC'
    );

    $stmt->execute([
        'equipement_id' => $id
    ]);

    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets,
    ], 'Détail de l’équipement');
}

function action_formulaire(): void
{
    $pdo = connecter();

    $equipements = $pdo->query(
        "SELECT * FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();

    $equipementSelectionne = $_GET['equipement'] ?? '';

    vue('formulaire', [
        'equipements' => $equipements,
        'equipementSelectionne' => $equipementSelectionne,
        'erreurs' => [],
    ], 'Nouveau prêt');
}


function action_enregistrer(): void
{
    $pdo = connecter();

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    $equipementSelectionne = $equipement;
    $erreurs = [];

    if (empty($emprunteur)) {
        $erreurs[] = "Le nom de l'emprunteur est requis.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse e-mail invalide.";
    }

    if (empty($date_sortie) || empty($date_retour)) {
        $erreurs[] = "Les dates de sortie et de retour sont requises.";
    }

    if (!empty($date_sortie) && !empty($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = "La date de retour ne peut pas être avant la date de sortie.";
    }

    if (empty($equipement)) {
        $erreurs[] = "Veuillez sélectionner un équipement.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM equipements
             WHERE id = :id AND etat = 'Disponible'"
        );

        $stmt->execute([
            'id' => $equipement
        ]);

        if (!$stmt->fetch()) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "INSERT INTO prets (
                    equipement_id,
                    emprunteur,
                    email,
                    date_sortie,
                    date_retour_prevue,
                    remarques
                ) VALUES (
                    :equipement_id,
                    :emprunteur,
                    :email,
                    :date_sortie,
                    :date_retour_prevue,
                    :remarques
                )"
            );

            $stmt->execute([
                'equipement_id' => $equipement,
                'emprunteur' => $emprunteur,
                'email' => $email,
                'date_sortie' => $date_sortie,
                'date_retour_prevue' => $date_retour,
                'remarques' => $remarques
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute([
                'id' => $equipement
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new PDOException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();

            $_SESSION['message'] = 'Prêt enregistré';

            rediriger('/equipements/' . (int) $equipement);

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
        }
    }

  
    $equipements = $pdo->query(
        "SELECT * FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'equipementSelectionne' => $equipementSelectionne,
        'emprunteur' => $emprunteur,
        'email' => $email,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
        'erreurs' => $erreurs,
    ], 'Nouveau prêt');
}


function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        'SELECT * FROM prets WHERE id = :id'
    );

    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
        return;
    }

    if ($pret['date_retour_effective'] !== null) {
        rediriger('/equipements/' . (int) $pret['equipement_id']);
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

        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Disponible'
             WHERE id = :equipement_id"
        );

        $stmt->execute([
            'equipement_id' => $pret['equipement_id'],
        ]);

        $pdo->commit();

        $_SESSION['message'] = 'Retour du matériel enregistré';

        rediriger('/equipements/' . (int) $pret['equipement_id']);

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, 'Une erreur est survenue lors du retour du matériel.');
    }
}