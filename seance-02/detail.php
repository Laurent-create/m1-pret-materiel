<?php
require __DIR__ . '/inc/db.php';

$id = $_GET['id'] ?? null;

if ($id === null) {
    header("HTTP/1.0 404 Not Found");
    exit("Identifiant d'équipement invalide.");
}

$pdo = connecter();

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
$stmt->execute(['id' => $id]);
$equipement = $stmt->fetch();

if (!$equipement) {
    header("HTTP/1.0 404 Not Found");
    exit("Équipement introuvable.");
}

$stmt = $pdo->prepare(
    'SELECT * FROM prets
     WHERE equipement_id = :id
     ORDER BY date_sortie DESC, id DESC'
);
$stmt->execute(['id' => $id]);
$prets = $stmt->fetchAll();

$couleurEtat = 'text-bg-danger';

if ($equipement['etat'] === 'Disponible') {
    $couleurEtat = 'text-bg-success';
} elseif ($equipement['etat'] === 'Prêté') {
    $couleurEtat = 'text-bg-warning';
}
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
        <a class="text-decoration-none mb-4" href="liste.php">Retour à la liste</a>
        <div class="border border-2 border-black p-4">
            <div class="d-flex justify-content-between">
                <h4>
                    <?= e($equipement['reference']) ?>
                    ·
                    <?= e($equipement['designation']) ?>
                </h4>
                <p>
                    <span class="badge <?= e($couleurEtat) ?>">
                        <?= e($equipement['etat']) ?>
                    </span>
                </p>
            </div>
            <p>Salle B12 · acheté en 2023</p>
            <a
                class="btn btn-primary"
                href="formulaire.php?equipement=<?= $equipement['id'] ?>">
                Emprunter
            </a>
        </div>
        <div class="mt-4">
            <h4>Historique des prêts</h4>
            <?php if (count($prets) === 0): ?>
                <p>Aucun prêt pour cet équipement.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($prets as $pret): ?>
                        <li>
                            <strong><?= e($pret['emprunteur']) ?></strong>
                            · Sortie : <?= e($pret['date_sortie']) ?>
                            · Retour prévu : <?= e($pret['date_retour_prevue']) ?>

                            <?php if ($pret['date_retour_effective'] !== null): ?>
                                · Retour effectif : <?= e($pret['date_retour_effective']) ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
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