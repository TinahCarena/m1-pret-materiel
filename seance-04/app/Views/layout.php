<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($titre ?? NOM_APPLICATION) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="<?= e(url('/css/style.css')) ?>">
</head>

<body>

    <header class="bg-dark text-white py-3">
        <div class="container">
            <h1 class="h3"><?= e(NOM_APPLICATION) ?></h1>

            <nav class="nav">
                <a href="<?= e(url('/')) ?>"
                   class="nav-link text-white <?= chemin_courant() === '/' ? 'active fw-bold' : '' ?>">
                    Accueil
                </a>

                <a href="<?= e(url('/equipements')) ?>"
                   class="nav-link text-white <?= chemin_courant() === '/equipements' ? 'active fw-bold' : '' ?>">
                    Équipements
                </a>

                <a href="<?= e(url('/prets/nouveau')) ?>"
                   class="nav-link text-white <?= chemin_courant() === '/prets/nouveau' ? 'active fw-bold' : '' ?>">
                    Nouveau prêt
                </a>
            </nav>
        </div>
    </header>

    <main class="container my-4">

        <?php if (!empty($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= e($_SESSION['message']) ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?= $contenu ?>
    </main>


    <footer class="text-center text-muted py-3 mt-4 border-top">
        <p>Application de gestion de matériel</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>