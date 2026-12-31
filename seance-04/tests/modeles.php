
<?php
define('DB_FILE', sys_get_temp_dir() . '/pret-tests-' . uniqid() . '.sqlite');

require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$reussites = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $reussites, $echecs;

    if ($condition) {
        echo "OK : $message\n";
        $reussites++;
    } else {
        echo "ECHEC : $message\n";
        $echecs++;
    }
}

try {
    $pdo = Database::connexion();
    $schema = file_get_contents(RACINE . '/schema.sql');
    $pdo->exec($schema);

    // 1. Tous les equipements.
    verifier(count(Equipement::tous()) === 4, 'Tous les equipements sont recuperes');

    // 2. Recherche d'un equipement.
    verifier(count(Equipement::tous('VP-001')) === 1, 'Recherche par reference');

    // 3. Equipement existant.
    verifier(Equipement::trouver(1) !== null, 'Recherche d un equipement existant');

    // 4. Equipement inexistant.
    verifier(Equipement::trouver(99999) === null, 'Recherche d un equipement inexistant');

    // 5. Equipements disponibles.
    verifier(count(Equipement::disponibles()) === 2, 'Recuperation des equipements disponibles');

    // Donnees pour les tests de pret.
    $dateSortie = date('Y-m-d');
    $dateRetour = date('Y-m-d', strtotime('+2 days'));

    $valeurs = [
        'emprunteur' => 'Test MVC',
        'email' => 'test@example.com',
        'equipement' => '1',
        'date_sortie' => $dateSortie,
        'date_retour' => $dateRetour,
        'remarques' => 'Test automatique',
    ];

    // 6. Validation correcte.
    verifier(Pret::valider($valeurs) === [], 'Validation d un pret correct');

    // 7. Adresse email incorrecte.
    $valeursInvalides = $valeurs;
    $valeursInvalides['email'] = 'email-invalide';

    verifier(count(Pret::valider($valeursInvalides)) > 0, 'Refus d une adresse email invalide');

    // 8. Equipement deja prete.
    $valeursOccupees = $valeurs;
    $valeursOccupees['equipement'] = '2';

    verifier(count(Pret::valider($valeursOccupees)) > 0, 'Refus d un equipement deja prete');

    // 9. Refus d'un pret de plus de 14 jours.
    $valeursLongues = $valeurs;
    $valeursLongues['date_retour'] = date('Y-m-d', strtotime('+15 days'));

    verifier(
        count(Pret::valider($valeursLongues)) > 0,
        'Refus d un pret de plus de 14 jours'
    );

    // 10. Enregistrement du pret.
    Pret::enregistrer($valeurs);

    verifier(!Equipement::estDisponible(1), 'Equipement marque comme prete apres enregistrement');

    // Recuperation du pret nouvellement cree.
    $pretId = (int) $pdo->lastInsertId();

    // 10. Retour du materiel.
    $pretRendu = Pret::rendre($pretId);

    verifier($pretRendu !== null, 'Retour du pret enregistre');

    // 11. Equipement de nouveau disponible.
    verifier(Equipement::estDisponible(1), 'Equipement redevenu disponible apres le retour');

} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
    $echecs++;
} finally {
    // Fermeture et suppression de la base temporaire.
    Database::fermer();
    $pdo = null;

    if (is_file(DB_FILE)) {
        unlink(DB_FILE);
    }
}

echo "\nResultat : $reussites reussite(s), $echecs echec(s).\n";

exit($echecs > 0 ? 1 : 0);
