<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('q');
        $etat = $this->requete->get('etat');
        $equipements = Equipement::tous($recherche, $etat);
        $this->vue('liste', compact('equipements', 'recherche', 'etat'), 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }
        $prets = Pret::deEquipement($id);
        $this->vue('detail', compact('equipement', 'prets'), 'Détail de l’équipement');
    }
}
