<main class="container flex-grow-1 my-4">
    <h1>Erreur <?= e((string) $code) ?></h1>
    <p><?= e($message) ?></p>
    <a href="<?= e(url('/')) ?>">Retour à l'accueil</a>
</main>
