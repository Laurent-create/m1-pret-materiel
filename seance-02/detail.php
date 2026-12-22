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
                            <a href="index.html" class="nav-link">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a href="liste.html" class="nav-link active" aria-current="page">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a href="formulaire.html" class="nav-link">Nouveau prêt</a>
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
        <a class="text-decoration-none mb-4" href="liste.html">Retour à la liste</a>
        <div class="border border-2 border-black p-4">
            <div class="d-flex justify-content-between">
                <h4>VP-001 · Vidéoprojecteur</h4>
                <p><span class="badge text-bg-success">Disponible</span></p>
            </div>
            <p>Salle B12 · acheté en 2023</p>
            <a class="btn btn-light" href="formulaire.html">Emprunter</a>
        </div>
        <div class="mt-4">
            <h4>Historique des prêts</h4>
            <ul>
                <li>
                    <p>Rakoto · 12/11 → 14/11</p>
                </li>
                <li>
                    <p>Rasoa · 03/11 → 05/11</p>
                </li>
            </ul>
        </div>
    </main>

    <footer class="text-center border-top text-body-secondary">
        <p class="mt-3">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var htmlStructure = document.documentElement;
        var button = document.getElementById("mode-sombre")
        document.addEventListener("click", function () {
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