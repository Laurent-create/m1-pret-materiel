<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $etat = trim((string) (Flight::request()->query->etat ?? ''));
        $equipements = Equipement::tous($recherche, $etat);
        // $this->vue('liste', compact('equipements', 'recherche', 'etat'), 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            // $this->erreur(404, 'Équipement introuvable.');
            return;
        }
        $prets = Pret::deEquipement($id);
        // $this->vue('detail', compact('equipement', 'prets'), 'Détail de l’équipement');
    }
}
