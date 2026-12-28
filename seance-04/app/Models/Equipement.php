<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = '', string $etat = ''): array
    {
        $requete = 'SELECT * FROM equipements';
        $conditions = [];
        if ($recherche !== '') {
            $conditions[] = 'designation LIKE :recherche';
        }
        if ($etat !== '') {
            $conditions[] = 'etat = :etat';
        }
        if ($conditions) {
            $requete .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $requete .= ' ORDER BY reference';
        $termeRecherche = '%' . $recherche . '%';
        $stmt = Database::connexion()->prepare($requete);
        if ($recherche !== '') {
            $stmt->bindParam(':recherche', $termeRecherche);
        }
        if ($etat !== '') {
            $stmt->bindParam(':etat', $etat);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE etat = :etat ORDER BY reference');
        $stmt->execute([':etat' => 'Disponible']);
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT 1 FROM equipements WHERE id = :id AND etat = :etat');
        $stmt->execute([':id' => $id, ':etat' => 'Disponible']);
        return $stmt->fetchColumn() !== false;
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        $decompte = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $decompte[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $decompte;
    }
}
