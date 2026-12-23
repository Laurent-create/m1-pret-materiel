<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html data-bs-theme="light" lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
</head>
<body class="min-vh-100 d-flex flex-column">
    <header>
        <nav class="navbar navbar-expand-md bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav m-auto gap-2">
                        <li class="nav-item"><a href="<?= e(url('/')) ?>" class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" <?= $chemin === '/' ? 'aria-current="page"' : '' ?>>Accueil</a></li>
                        <li class="nav-item"><a href="<?= e(url('/equipements')) ?>" class="nav-link <?= $chemin === '/equipements' || strpos($chemin, '/equipements/') === 0 ? 'active' : '' ?>" <?= $chemin === '/equipements' || strpos($chemin, '/equipements/') === 0 ? 'aria-current="page"' : '' ?>>Équipements</a></li>
                        <li class="nav-item"><a href="<?= e(url('/prets/nouveau')) ?>" class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>" <?= $chemin === '/prets/nouveau' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a></li>
                    </ul>
                </div>
                <button class="btn btn-light" id="mode-sombre" type="button">Sombre</button>
            </div>
        </nav>
    </header>

    <?= $contenu ?>

    <footer class="text-center border-top text-body-secondary">
        <p class="mt-3">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var htmlStructure = document.documentElement;
        var button = document.getElementById('mode-sombre');
        button.addEventListener('click', function () {
            if (htmlStructure.getAttribute('data-bs-theme') === 'light') {
                htmlStructure.setAttribute('data-bs-theme', 'dark');
                button.textContent = 'Clair';
            } else {
                htmlStructure.setAttribute('data-bs-theme', 'light');
                button.textContent = 'Sombre';
            }
        });
    </script>
</body>
</html>
