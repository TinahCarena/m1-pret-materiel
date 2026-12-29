<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query( "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$equipementSelectionne = $_POST['equipement'] ?? $_GET['equipement'] ?? '';
$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');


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
            "SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'"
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
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute([
                'id' => $equipement
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new PDOException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();

            header('Location: detail.php?id=' . $equipement);
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
        }
    }
}

$titre = 'Nouveau prêt';
$pageActive = 'formulaire';

require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2>Nouveau prêt</h2>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

<form action="#" method="post" novalidate>

  <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($emprunteur ?? '') ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" id="email" name="email" class="form-control" value="<?= e($email ?? '') ?>" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select id="equipement" name="equipement" class="form-select" required>
       <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>"
              <?= (int) $eq['id'] === (int) $equipementSelectionne ? 'selected' : '' ?>>
              <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
          </option>
        <?php endforeach; ?>
    </select>
  </div>

  <div class="row">
     <div class="col-md-6 mb-3">
    <label for="date_sortie" class="form-label">Date de sortie</label>
    <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($date_sortie ?? '') ?>" required>
  </div>

  <div class="col-md-6 mb-3">
    <label for="date_retour" class="form-label">Retour prévu</label>
    <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($date_retour ?? '') ?>" required>
  </div>

  </div>

  <div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea id="remarques" name="remarques" class="form-control" rows="3"><?= e($remarques ?? '') ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>

  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>