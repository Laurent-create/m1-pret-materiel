<?php
require __DIR__ . '/inc/db.php';

$titre = 'Nouveau Pret';
$pageActive = 'formulaire';

require __DIR__ . '/inc/header.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$equipementsDispo = [];
$error = null;
foreach ($equipements as $eq) {
    if (e($eq['etat']) === "Disponible") {
        $equipementsDispo[e($eq['id'])] = $eq;
    }
}

$id = $_GET['equipement'] ?? null;
if ($id != null) {
    $existe = $equipementsDispo[$id] ?? null;
    if ($existe === null) {
        $error = "L'équiepement selectionner n'est pas disponible";
    }
}

$reference = $_POST['equipement'] ?? null;
$nom = $_POST['nom'] ?? null;
$email = $_POST['email'] ?? null;
$dateSortie = $_POST['date_sortie'] ?? null;
$dateRetour = $_POST['date_retour'] ?? null;
$remarque = $_POST['remarques'] ?? null;

if ($nom != null || $email != null || $dateSortie != null || $dateRetour != null) {
    $ServerValidation = valide($nom, $email, $dateSortie, $dateRetour);
    if ($ServerValidation !== "success") {
        $error = $ServerValidation;
    }
    $bool = true;

    $eq_id = 0;
    foreach ($equipementsDispo as $eq) {
        if (e($eq['reference']) === e($reference)) {
            $bool = false;
            $eq_id = e($eq['id']);
        }
    }

    if ($bool) {
        $error = "équipement non dispo";
    }

    if ($ServerValidation === "success" && !$bool) {
        echo "Ici";
        $retour = insertionPret($nom, $eq_id, $email, $dateSortie, $dateRetour, $remarque);
        if ($retour === "success") {
            header("Location: liste.php");
        } else {
            $error = $retour;
        }
    }
}
?>
<main class="container flex-grow-1 d-flex flex-column justify-content-center my-4">
    <?php if ($error != null): ?>
        <div>
            <span class="text-danger"><?= e($error) ?></span>
        </div>
    <?php endif; ?>
    <h2>Nouveau prêt</h2>
    <form action="formulaire.php" method="post">
        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="nom" value="<?php echo $nom; ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" value="<?php echo $email; ?>" required>
        </div>

        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
                <?php foreach ($equipementsDispo as $eq): ?>
                    <?php if ($existe != null && e($existe["id"]) === e($eq["id"]) || ($reference != null && e($eq['reference']) === e($reference))): ?>
                        <option value="<?= e($eq['reference']) ?>" selected><?= e($eq['designation']) ?></option>
                    <?php else: ?>
                        <option value="<?= e($eq['reference']) ?>"><?= e($eq['designation']) ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3 row">
            <div class="col-md-6">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?php echo $dateSortie; ?>" required>
            </div>

            <div class="col-md-6">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?php echo $dateRetour; ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>

</main>

<?php require __DIR__ . '/inc/footer.php'; ?>