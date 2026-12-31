  <main class="container my-4">
    <a href="<?= e(url('/equipements')) ?>">Retour à la liste</a>
    <h2>Détail de l'équipement</h2>
    <p>Référence : <?= e($equipement['reference']) ?></p>

    <p>Désignation : <?= e($equipement['designation']) ?></p>

    <p>
        Statut :
        <span class="badge bg-<?= e(classe_etat($equipement['etat'])) ?>">
            <?= e($equipement['etat']) ?>
        </span>
    </p>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>"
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
                <?= e(
                    $pret['date_retour_effective']
                        ?? $pret['date_retour_prevue']
                ) ?>
            </td>

            <td>
                <?php if ($pret['date_retour_effective']): ?>
                    <span class="badge bg-success">Terminé</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">En cours</span>

                    <form
                        action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                        method="post"
                        class="mt-2"
                    >
                        <button type="submit" class="btn btn-sm btn-success">
                            Enregistrer le retour
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
</table>
</main>
