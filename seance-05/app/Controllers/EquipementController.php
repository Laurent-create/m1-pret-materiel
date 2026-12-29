<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $query = Flight::request()->query;
        $recherche = is_string($query->q ?? null) ? trim($query->q) : '';
        $etat = is_string($query->etat ?? null) ? trim($query->etat) : '';
        $equipements = Equipement::tous($recherche, $etat);
        afficher('liste', compact('equipements', 'recherche', 'etat'), 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
            return;
        }
        $prets = Pret::deEquipement($id);
        afficher('detail', compact('equipement', 'prets'), 'Détail de l’équipement');
    }

    public function apiListe(): void
    {
        Flight::json(Equipement::tous());
    }

    public function apiDetail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            Flight::json(['message' => 'Équipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
