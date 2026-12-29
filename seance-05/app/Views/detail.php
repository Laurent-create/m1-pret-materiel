<main class="container flex-grow-1 my-4">
    <a class="text-decoration-none d-inline-block mb-4" href="<?= e(url('/equipements')) ?>">Retour à la liste</a>
    <div class="border border-2 p-4">
        <div class="d-flex justify-content-between">
            <h4><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h4>
            <p><span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span></p>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>">Emprunter</a>
        <?php endif; ?>
    </div>
    <div class="mt-4">
        <h4>Historique des prêts</h4>
        <?php if (count($prets) === 0): ?>
            <p>Aucun prêt pour cet équipement.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li class="mb-2">
                        <strong><?= e($pret['emprunteur']) ?></strong>
                        · Sortie : <?= e($pret['date_sortie']) ?>
                        · Retour prévu : <?= e($pret['date_retour_prevue']) ?>
                        <?php if ($pret['date_retour_effective'] !== null): ?>
                            · Retour effectif : <?= e($pret['date_retour_effective']) ?>
                        <?php else: ?>
                            <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post" class="d-inline">
                                <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</main>
