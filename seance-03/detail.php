<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit($id)) {
    http_response_code(404);
    exit("Équipement introuvable.");
}

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
$stmt->execute(['id' => $id]);

$equipement = $stmt->fetch();

if (!$equipement) {
    http_response_code(404);
    exit("Équipement introuvable.");
}

  $stmt = $pdo->prepare(
      'SELECT * FROM prets
      WHERE equipement_id = :equipement_id
      ORDER BY date_sortie DESC'
  );

  $stmt->execute(['equipement_id' => $id]);

  $prets = $stmt->fetchAll();

  $titre = 'Détail de l’équipement';
  $pageActive = 'liste';

  require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <a href="liste.php">Retour à la liste</a>
    <h2>Détail de l'équipement</h2>
    <p>Référence : <?= e($equipement['reference']) ?></p>

    <p>Désignation : <?= e($equipement['designation']) ?></p>

    <p>
        Statut :
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <span class="badge bg-success">Disponible</span>
        <?php elseif ($equipement['etat'] === 'Prêté'): ?>
            <span class="badge bg-warning text-dark">Prêté</span>
        <?php else: ?>
            <span class="badge bg-danger">En panne</span>
        <?php endif; ?>
    </p>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
          class="btn btn-primary">
            Emprunter cet équipement
        </a>
    <?php endif; ?>
    <h3 class="mt-4">Historique des prêts</h3>
    <table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>Emprunteur</th>
            <th>Date de sortie</th>
            <th>Date de retour</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($prets)): ?>
        <tr>
            <td colspan="4" class="text-center">
                Aucun prêt enregistré pour cet équipement.
            </td>
        </tr>
    <?php else: ?>
        <?php foreach ($prets as $pret): ?>
            <tr>
                <td><?= e($pret['emprunteur']) ?></td>
                <td><?= e($pret['date_sortie']) ?></td>
                <td>
                    <?= e($pret['date_retour_effective'] ?? $pret['date_retour_prevue']) ?>
                </td>
                <td>
                    <?= $pret['date_retour_effective'] ? 'Terminé' : 'En cours' ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
</table>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>