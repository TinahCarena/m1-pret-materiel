<?php
require __DIR__ . '/inc/db.php';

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

$titre = 'Liste des équipements';
$pageActive = 'liste';

require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2>Équipements</h2>
    <form method="get" action="liste.php" class="mb-3">
        <div class="input-group">
            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Rechercher par désignation"
                value="<?= e($q) ?>"
            >
            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>
        </div>
    </form>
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