<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;
use Throwable;

class PretController
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $selection = Flight::request()->query->equipement ?? '';
        $valeurs = ['equipement' => is_string($selection) ? trim($selection) : '', 'nom' => '', 'email' => '', 'date_sortie' => '', 'date_retour' => '', 'remarques' => ''];
        afficher('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => []], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [];
        $donnees = Flight::request()->data;
        foreach (['equipement', 'nom', 'email', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
            $valeur = $donnees->$champ ?? '';
            $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
        }
        $erreurs = Pret::valider($valeurs);
        if (!$erreurs) {
            try {
                if (Pret::enregistrer($valeurs)) {
                    Flight::redirect(url('/equipements/' . (int) $valeurs['equipement']));
                    return;
                }
                $erreurs[] = 'Cet équipement n’est pas disponible.';
            } catch (Throwable $exception) {
                $erreurs[] = 'Impossible d’enregistrer le prêt.';
            }
        }
        $equipements = Equipement::disponibles();
        afficher('formulaire', compact('equipements', 'valeurs', 'erreurs'), 'Nouveau prêt');
    }

    public function retour(string $id): void
    {
        try {
            $equipementId = Pret::rendre((int) $id);
            if ($equipementId === false) {
                erreur(404, 'Prêt en cours introuvable.');
                return;
            }
            Flight::redirect(url('/equipements/' . $equipementId));
            return;
        } catch (Throwable $exception) {
            erreur(500, 'Impossible d’enregistrer le retour.');
        }
    }
}
