<?php

namespace App\Models;

use App\Core\Database;
use DateTime;
use Throwable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (trim($valeurs['nom'] ?? '') === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }

        if (!filter_var($valeurs['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'L’adresse e-mail est invalide.';
        }

        $datesValides = true;
        foreach (['date_sortie', 'date_retour'] as $champ) {
            $texte = $valeurs[$champ] ?? '';
            $date = DateTime::createFromFormat('!Y-m-d', $texte);
            if (!$date || $date->format('Y-m-d') !== $texte) {
                $erreurs[] = 'Les dates de sortie et de retour sont obligatoires et doivent être valides.';
                $datesValides = false;
                break;
            }
        }

        if ($datesValides && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'La date de retour doit être postérieure ou égale à la date de sortie.';
        } elseif ($datesValides) {
            $sortie = new DateTime($valeurs['date_sortie']);
            $retour = new DateTime($valeurs['date_retour']);
            if ($sortie->diff($retour)->days > 14) {
                $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
            }
        }

        $id = (int) ($valeurs['equipement'] ?? 0);

        if ($id < 1 || !Equipement::estDisponible($id)) {
            $erreurs[] = 'Sélectionnez un équipement disponible.';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $stmt->execute(['id' => $valeurs['equipement']]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:id, :nom, :email, :sortie, :retour, :remarques)');
            $stmt->execute(['id' => $valeurs['equipement'], 'nom' => $valeurs['nom'], 'email' => $valeurs['email'], 'sortie' => $valeurs['date_sortie'], 'retour' => $valeurs['date_retour'], 'remarques' => $valeurs['remarques']]);
            $pdo->commit();

            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function rendre(int $id): int|false
    {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL');
            $stmt->execute(['id' => $id]);
            $pret = $stmt->fetch();
            if (!$pret) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime') WHERE id = :id AND date_retour_effective IS NULL");
            $stmt->execute(['id' => $id]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté' AND NOT EXISTS (SELECT 1 FROM prets WHERE equipement_id = :equipement_id AND date_retour_effective IS NULL)");
            $stmt->execute(['id' => $pret['equipement_id'], 'equipement_id' => $pret['equipement_id']]);
            $pdo->commit();

            return (int) $pret['equipement_id'];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}
