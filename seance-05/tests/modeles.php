<?php

require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "OK : $message\n";
    } else {
        echo "ÉCHEC : $message\n";
        $echecs++;
    }
}

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

try {
    $pdo = Database::connexion();
    $schema = file_get_contents(RACINE . '/schema.sql');

    if ($schema === false) {
        throw new RuntimeException('Impossible de lire le schéma SQL.');
    }

    $pdo->exec($schema);

    $tous = Equipement::tous();
    $recherche = Equipement::tous('portable');
    verifier(count($tous) === 4 && $tous[0]['reference'] === 'CA-007' && count($recherche) === 1 && $recherche[0]['reference'] === 'PC-014', 'Liste avec et sans recherche');
    $existant = Equipement::trouver(1);
    verifier($existant !== false && $existant['reference'] === 'VP-001' && Equipement::trouver(99999) === false, 'Recherche d’un identifiant existant et inexistant');

    $disponibles = Equipement::disponibles();
    verifier(count($disponibles) === 2 && array_column($disponibles, 'reference') === ['RP-003', 'VP-001'], 'Liste des équipements disponibles');

    $valeurs = [
        'equipement' => '1',
        'nom' => 'Test',
        'email' => 'test@example.com',
        'date_sortie' => '2026-12-10',
        'date_retour' => '2026-12-11',
        'remarques' => 'Essai',
    ];
    verifier(Pret::valider($valeurs) === [], 'Validation d’un prêt valide');
    $emailInvalide = $valeurs;
    $emailInvalide['email'] = 'invalide';
    verifier(count(Pret::valider($emailInvalide)) > 0, 'E-mail invalide refusé');
    $equipementPrete = $valeurs;
    $equipementPrete['equipement'] = '2';
    verifier(count(Pret::valider($equipementPrete)) > 0, 'Équipement déjà prêté refusé');

    $enregistre = Pret::enregistrer($valeurs);
    $prets = Pret::deEquipement(1);
    $nouveauPret = null;
    foreach ($prets as $pret) {
        if ($pret['date_retour_effective'] === null) {
            $nouveauPret = $pret;
            break;
        }
    }

    verifier($enregistre && $nouveauPret !== null && Equipement::trouver(1)['etat'] === 'Prêté', 'Enregistrement et état Prêté');
    $rendu = $nouveauPret !== null ? Pret::rendre((int) $nouveauPret['id']) : false;
    verifier($rendu === 1 && Equipement::estDisponible(1), 'Retour et état Disponible');
} catch (Throwable $exception) {
    verifier(false, 'Erreur pendant les tests : ' . $exception->getMessage());
}
