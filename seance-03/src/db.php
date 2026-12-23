<?php
const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function valide(?string $nom, ?string $email, ?string $dateEntree, ?string $dateRetour): string
{
    if ($nom === '') {
        return "Username is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address.";
    }

    if ($dateEntree === "" && $dateRetour === "") {
        return "Date obligatoire";
    }

    if ($dateRetour < $dateEntree) {
        return "Date retour invalide";
    }

    return "success";
}

function insertionPret(string $nom, string $eq_id, string $email, string $dateEntree, string $dateRetour, string $remarque)
{
    $pdo = connecter();
    try {
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES (:eqId, :nom, :email,:dateS,:dateRe,null,:remarque)");
        $stmt->bindParam(':eqId', $eq_id);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':dateS', $dateEntree);
        $stmt->bindParam(':dateRe', $dateRetour);
        $stmt->bindParam(':remarque', $remarque);
        $stmt->execute();

        $b = $pdo->prepare("UPDATE `equipements` SET etat='Prêté' WHERE id=:id ");
        $b->bindParam(":id", $eq_id);
        $b->execute();

        $pdo->commit();
        return "success";
    } catch (Exception $e) {
        $pdo->rollBack();
        return "Failed: " . $e->getMessage();
    }
}
