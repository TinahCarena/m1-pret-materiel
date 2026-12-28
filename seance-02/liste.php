<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$titre = 'Liste des équipements';
$pageActive = 'liste';

require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        if (empty($equipements)): ?>
          <tr>
            <td colspan="4" class="text-center">Aucun équipement</td>
          </tr>
        <?php else: ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td>
              <?php if ($eq['etat'] === 'Disponible'): ?>
                  <span class="badge bg-success">Disponible</span>
              <?php elseif ($eq['etat'] === 'Prêté'): ?>
                  <span class="badge bg-warning text-dark">Prêté</span>
              <?php else: ?>
                  <span class="badge bg-danger">En panne</span>
              <?php endif; ?>
            </td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>