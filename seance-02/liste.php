<?php
require __DIR__ . '/inc/db.php';

$titre = 'Equipements';
$pageActive = 'equipements';

require __DIR__ . '/inc/header.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<main class="container flex-grow-1 d-flex flex-column justify-content-center m-4">
    <h2>Équipements</h2>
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