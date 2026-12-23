<main class="container flex-grow-1 my-4">
    <h2>Équipements</h2>
    <form action="<?= e(url('/equipements')) ?>" method="get" class="mb-3">
        <label for="q" class="form-label">Rechercher par désignation</label>
        <div class="d-flex gap-2">
            <input class="form-control" type="search" id="q" name="q" value="<?= e($recherche) ?>">
            <label for="etat" class="visually-hidden">État</label>
            <select class="form-select" id="etat" name="etat">
                <option value="">Tous les états</option>
                <?php foreach (['Disponible', 'Prêté', 'En panne'] as $choixEtat): ?>
                    <option value="<?= e($choixEtat) ?>" <?= $etat === $choixEtat ? 'selected' : '' ?>><?= e($choixEtat) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Rechercher</button>
        </div>
    </form>

    <?php if (count($equipements) === 0): ?>
        <p>Aucun équipement</p>
    <?php else: ?>
        <table class="table table-striped table-hover">
            <thead><tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td><span class="badge <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
