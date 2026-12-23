<?php

function action_accueil(): void
{
    $pdo = connecter();

    $total = (int) $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
    $disponibles = (int) $pdo->query("SELECT COUNT(*) FROM equipements WHERE etat = 'Disponible'")->fetchColumn();
    $pretes = (int) $pdo->query("SELECT COUNT(*) FROM equipements WHERE etat = 'Prêté'")->fetchColumn();
    $pannes = (int) $pdo->query("SELECT COUNT(*) FROM equipements WHERE etat = 'En panne'")->fetchColumn();

    vue('accueil', [
        'total' => $total,
        'disponibles' => $disponibles,
        'pretes' => $pretes,
        'pannes' => $pannes
    ], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = trim($_GET['q'] ?? '');
    $etat = trim($_GET['etat'] ?? '');

    $etats_valides = ['Disponible', 'Prêté', 'En panne'];

    if ($etat !== '' && !in_array($etat, $etats_valides, true)) {
        $etat = '';
    }

    $conditions = [];
    $parametres = [];

    if ($q !== '') {
        $conditions[] = 'designation LIKE ?';
        $parametres[] = '%' . $q . '%';
    }

    if ($etat !== '') {
        $conditions[] = 'etat = ?';
        $parametres[] = $etat;
    }

    $sql = 'SELECT * FROM equipements';

    if ($conditions !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY reference';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametres);
    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
        'etat' => $etat
    ], 'Liste des équipements');
}

function action_detail(string $id): void
{
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        erreur(404, 'Équipement introuvable.');
    }

    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail de l’équipement');
}

function action_formulaire(): void
{
    $pdo = connecter();

    $stmt = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
    $equipements = $stmt->fetchAll();

    $equipement_id = filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT);

    vue('formulaire', [
        'equipements' => $equipements,
        'donnees' => [
            'equipement_id' => $equipement_id ?: '',
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => date('Y-m-d'),
            'date_retour_prevue' => '',
            'remarques' => ''
        ],
        'erreurs' => []
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $donnees = [
        'equipement_id' => trim($_POST['equipement_id'] ?? ''),
        'emprunteur' => trim($_POST['emprunteur'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour_prevue' => trim($_POST['date_retour_prevue'] ?? ''),
        'remarques' => trim($_POST['remarques'] ?? '')
    ];

    $erreurs = [];

    $equipement_id = filter_var($donnees['equipement_id'], FILTER_VALIDATE_INT);

    if ($equipement_id === false || $equipement_id <= 0) {
        $erreurs['equipement_id'] = 'Veuillez sélectionner un équipement valide.';
    }

    if ($donnees['emprunteur'] === '') {
        $erreurs['emprunteur'] = 'Le nom de l’emprunteur est obligatoire.';
    }

    if ($donnees['email'] === '') {
        $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
    } elseif (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'L’adresse e-mail est invalide.';
    }

    $date_sortie = DateTime::createFromFormat('!Y-m-d', $donnees['date_sortie']);
    $date_retour = DateTime::createFromFormat('!Y-m-d', $donnees['date_retour_prevue']);

    if (!$date_sortie || $date_sortie->format('Y-m-d') !== $donnees['date_sortie']) {
        $erreurs['date_sortie'] = 'La date de sortie est invalide.';
    }

    if (!$date_retour || $date_retour->format('Y-m-d') !== $donnees['date_retour_prevue']) {
        $erreurs['date_retour_prevue'] = 'La date de retour prévue est invalide.';
    } elseif ($date_sortie && $date_retour < $date_sortie) {
        $erreurs['date_retour_prevue'] = 'La date de retour doit être postérieure ou égale à la date de sortie.';
    }

    $equipement = null;

    if ($equipement_id !== false && $equipement_id > 0) {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
        $stmt->execute([$equipement_id]);
        $equipement = $stmt->fetch();

        if (!$equipement || $equipement['etat'] !== 'Disponible') {
            $erreurs['equipement_id'] = 'Cet équipement n’est pas disponible.';
        }
    }

    if ($erreurs !== []) {
        $stmt = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        $equipements = $stmt->fetchAll();

        vue('formulaire', [
            'equipements' => $equipements,
            'donnees' => $donnees,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');

        return;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $stmt->execute([$equipement_id]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Cet équipement n’est plus disponible.');
        }

        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $equipement_id,
            $donnees['emprunteur'],
            $donnees['email'],
            $donnees['date_sortie'],
            $donnees['date_retour_prevue'],
            $donnees['remarques']
        ]);

        $pdo->commit();

        rediriger('equipements/' . $equipement_id);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, 'Une erreur est survenue lors de l’enregistrement du prêt.');
    }
}
