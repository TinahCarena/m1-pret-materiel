<main class="container my-5">
    <div class="alert alert-danger">
        <h2>Erreur <?= (int) $code ?></h2>

        <p class="mb-0">
            <?= e($message) ?>
        </p>
    </div>

    <a href="<?= e(url('/')) ?>" class="btn btn-primary">
        Retour à l'accueil
    </a>
</main>