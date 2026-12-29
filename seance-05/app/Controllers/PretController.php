<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Throwable;

class PretController
{
    public function formulaire(): void
    {
        /*
        $equipements = Equipement::disponibles();
        $valeurs = ['equipement' => $this->requete->get('equipement'), 'nom' => '', 'email' => '', 'date_sortie' => '', 'date_retour' => '', 'remarques' => ''];
        $this->vue('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => []], 'Nouveau prêt');
        */
    }

    public function enregistrer(): void
    {
        /*
        $valeurs = [];
        foreach (['equipement', 'nom', 'email', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
            $valeurs[$champ] = $this->requete->post($champ);
        }
        $erreurs = Pret::valider($valeurs);
        if (!$erreurs) {
            try {
                if (Pret::enregistrer($valeurs)) {
                    $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
                }
                $erreurs[] = 'Cet équipement n’est pas disponible.';
            } catch (Throwable $exception) {
                $erreurs[] = 'Impossible d’enregistrer le prêt.';
            }
        }
        $equipements = Equipement::disponibles();
        $this->vue('formulaire', compact('equipements', 'valeurs', 'erreurs'), 'Nouveau prêt');
        */
    }

    public function retour(int $id): void
    {
        /*
        try {
            $equipementId = Pret::rendre($id);
            if ($equipementId === false) {
                $this->erreur(404, 'Prêt en cours introuvable.');
                return;
            }
            $this->rediriger('/equipements/' . $equipementId);
        } catch (Throwable $exception) {
            $this->erreur(500, 'Impossible d’enregistrer le retour.');
        }
        */
    }
}
