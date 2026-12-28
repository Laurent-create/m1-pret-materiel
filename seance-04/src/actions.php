<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $recherche = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
    $etat = isset($_GET['etat']) && is_string($_GET['etat']) ? $_GET['etat'] : '';
    $sql = 'SELECT * FROM equipements WHERE designation LIKE :recherche';
    if ($etat !== '') {
        $sql .= ' AND etat = :etat';
    }
    $sql .= ' ORDER BY reference';

    $stmt = connecter()->prepare($sql);
    $termeRecherche = '%' . $recherche . '%';
    $stmt->bindParam(':recherche', $termeRecherche);
    if ($etat !== '') {
        $stmt->bindParam(':etat', $etat);
    }
    $stmt->execute();

    vue('liste', ['equipements' => $stmt->fetchAll(), 'recherche' => $recherche, 'etat' => $etat], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
    $stmt->execute(['id' => $id]);
    vue('detail', ['equipement' => $equipement, 'prets' => $stmt->fetchAll()], 'Détail de l’équipement');
}

function action_formulaire(): void
{
    $equipements = connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    $id = isset($_GET['equipement']) && is_string($_GET['equipement']) ? $_GET['equipement'] : '';
    $valeurs = ['equipement' => $id, 'nom' => '', 'email' => '', 'date_sortie' => '', 'date_retour' => '', 'remarques' => ''];
    vue('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => []], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $valeurs = [];
    foreach (['equipement', 'nom', 'email', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $valeurs[$champ] = isset($_POST[$champ]) && is_string($_POST[$champ]) ? trim($_POST[$champ]) : '';
    }

    $pdo = connecter();
    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    $erreurs = [];
    if ($valeurs['nom'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }
    foreach (['date_sortie', 'date_retour'] as $champ) {
        $date = DateTime::createFromFormat('!Y-m-d', $valeurs[$champ]);
        if (!$date || $date->format('Y-m-d') !== $valeurs[$champ]) {
            $erreurs[] = 'Les dates de sortie et de retour sont obligatoires et doivent être valides.';
            break;
        }
    }
    if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== '' && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'La date de retour doit être postérieure ou égale à la date de sortie.';
    }
    $id = filter_var($valeurs['equipement'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        $erreurs[] = 'Sélectionnez un équipement disponible.';
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $stmt->execute(['id' => $id]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'Cet équipement n’est pas disponible.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:id, :nom, :email, :sortie, :retour, :remarques)');
                $stmt->execute(['id' => $id, 'nom' => $valeurs['nom'], 'email' => $valeurs['email'], 'sortie' => $valeurs['date_sortie'], 'retour' => $valeurs['date_retour'], 'remarques' => $valeurs['remarques']]);
                $pdo->commit();
                rediriger('/equipements/' . $id);
            }
        } catch (Exception $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'Impossible d’enregistrer le prêt.';
        }
    }

    vue('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => $erreurs], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL');
        $stmt->execute(['id' => $id]);
        $pret = $stmt->fetch();
        if (!$pret) {
            $pdo->rollBack();
            erreur(404, 'Prêt en cours introuvable.');
            return;
        }

        $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime') WHERE id = :id AND date_retour_effective IS NULL");
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été retourné.');
            return;
        }
        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté' AND NOT EXISTS (SELECT 1 FROM prets WHERE equipement_id = :equipement_id AND date_retour_effective IS NULL)");
        $stmt->execute(['id' => $pret['equipement_id'], 'equipement_id' => $pret['equipement_id']]);
        $pdo->commit();
        rediriger('/equipements/' . (int) $pret['equipement_id']);
    } catch (Exception $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, 'Impossible d’enregistrer le retour.');
    }
}
