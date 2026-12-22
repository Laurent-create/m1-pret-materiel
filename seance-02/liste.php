<?php
require __DIR__ . '/inc/db.php';

$titre = 'Equipements';
$pageActive = 'equipements';

require __DIR__ . '/inc/header.php';

$pdo = connecter();
$recherche = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$etat = isset($_GET['etat']) && is_string($_GET['etat']) ? $_GET['etat'] : '';
$sql = 'SELECT * FROM equipements WHERE designation LIKE :recherche';
if ($etat !== '') {
    $sql .= ' AND etat = :etat';
}
$sql .= ' ORDER BY reference';
$stmt = $pdo->prepare($sql);
$termeRecherche = '%' . $recherche . '%';
$stmt->bindParam(':recherche', $termeRecherche);
if ($etat !== '') {
    $stmt->bindParam(':etat', $etat);
}
$stmt->execute();
$equipements = $stmt->fetchAll();
?>
<main class="container flex-grow-1 d-flex flex-column justify-content-center m-4">
    <h2>Équipements</h2>
    <form action="liste.php" method="get" class="mb-3">
        <label for="q" class="form-label">Rechercher par désignation</label>
        <div class="d-flex gap-2">
            <input class="form-control" type="search" id="q" name="q" value="<?= e($recherche) ?>">
            <label for="etat" class="visually-hidden">État</label>
            <select class="form-select" id="etat" name="etat">
                <option value="">Tous les états</option>
                <?php foreach (['Disponible', 'Prêté', 'En panne'] as $choixEtat): ?>
                    <option value="<?= e($choixEtat) ?>" <?= $etat === $choixEtat ? 'selected' : '' ?>>
                        <?= e($choixEtat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Rechercher</button>
        </div>
    </form>
    <?php if (count($equipements) < 1): ?>
        <p>Aucun équipement</p>
    <?php endif; ?>
    <?php if (count($equipements) >= 1): ?>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <?php if (e($eq['etat']) === "Disponible"): ?>
                            <td>
                                <span class="badge text-bg-success">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                        <?php endif; ?>
                        <?php if (e($eq['etat']) === "Prêté"): ?>
                            <td>
                                <span class="badge text-bg-warning">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                        <?php endif; ?>
                        <?php if (e($eq['etat']) === "En panne"): ?>
                            <td>
                                <span class="badge text-bg-danger">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                        <?php endif; ?>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
