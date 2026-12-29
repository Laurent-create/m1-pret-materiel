<main class="container flex-grow-1 my-4">
    <h2>Nouveau prêt</h2>
    <?php if ($erreurs): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($erreurs as $message): ?>
                    <li><?= e($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="nom" value="<?= e($valeurs['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement" required>
                <option value="">Choisir un équipement</option>
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= $valeurs['equipement'] === (string) $eq['id'] ? 'selected' : '' ?>>
                        <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3 row">
            <div class="col-md-6">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
</main>
