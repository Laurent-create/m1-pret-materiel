<?php
// Valeurs utilisées si une page ne les définit pas.
$titre = $titre ?? 'Prêt de matériel';
$pageActive = $pageActive ?? '';
?>

<!DOCTYPE html>
<html data-bs-theme="light" lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | <?php echo $titre; ?></title>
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
                            <a href="index.php" class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                                <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a href="liste.php" class="nav-link <?= $pageActive === 'equipements' ? 'active' : '' ?>"
                                <?= $pageActive === 'equipements' ? 'aria-current="page"' : '' ?>>Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a href="formulaire.php" class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                                <?= $pageActive === 'formulaire' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
                <button class="btn btn-light" id="mode-sombre" type="button">
                    Sombre
                </button>
            </div>
        </nav>
    </header>