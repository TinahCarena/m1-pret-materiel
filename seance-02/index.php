<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$pageActive = 'accueil';

require __DIR__ . '/inc/header.php';

$pdo = connecter();

$stmt = $pdo->query(
    'SELECT etat, COUNT(*) AS total
     FROM equipements
     GROUP BY etat'
);

$statistiques = $stmt->fetchAll();
?>

<main class="container my-4">
    <h2>Bienvenue</h2>
    <p>Bienvenue dans l'application de gestion des prêts de matériel.</p>
   
    <h4>État du matériel</h4>

    <div class="row g-3 mb-4">
    <?php foreach ($statistiques as $stat) : ?>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">
                        <?= e($stat['etat']) ?>
                    </h5>

                    <p class="display-4 fw-bold mb-0">
                        <?= (int) $stat['total'] ?>
                    </p>

                    <p class="text-muted mb-0">
                        <?= (int) $stat['total'] > 1 ? 'équipements' : 'équipement' ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>