<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!DOCTYPE html>
<html data-bs-theme="light" lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>

<body class="min-vh-100 d-flex flex-column">
    <header>
        <nav class="navbar navbar-expand-md bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav m-auto gap-2">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a href="liste.php" class="nav-link active" aria-current="page">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a href="formulaire.php" class="nav-link">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
                <button class="btn btn-light" id="mode-sombre" type="button">
                    Sombre
                </button>
            </div>
        </nav>
    </header>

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

    <footer class="text-center border-top text-body-secondary">
        <p class="mt-3">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var htmlStructure = document.documentElement;
        var button = document.getElementById("mode-sombre")
        button.addEventListener("click", function() {
            if (htmlStructure.getAttribute("data-bs-theme") === "light") {
                htmlStructure.setAttribute("data-bs-theme", "dark");
                button.textContent = "dark";
            } else {
                htmlStructure.setAttribute("data-bs-theme", "light");
                button.textContent = "light";
            }
        })
    </script>
</body>

</html>