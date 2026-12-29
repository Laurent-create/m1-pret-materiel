<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    switch ($etat) {
        case 'Disponible':
            return 'text-bg-success';
        case 'Prêté':
            return 'text-bg-warning';
        case 'En panne':
            return 'text-bg-danger';
        default:
            return 'text-bg-secondary';
    }
}

function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
}

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur(int $code, string $message): void
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    $contenu = ob_get_clean();
    Flight::halt($code, $contenu);
}
