<?php

function action_accueil(): void
{
    $parEtat = connecter()
        ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
        ->fetchAll(PDO::FETCH_KEY_PAIR);
    $parEtat += ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];

    vue('accueil', ['parEtat' => $parEtat], 'Tableau de bord');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = $_GET['q'] ?? '';

    if ($q !== '') {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
        $stmt->execute(['%' . $q . '%']);
    } else {
        $stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference');
    }

    vue('liste', [
        'q'           => $q,
        'equipements' => $stmt->fetchAll(),
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmt = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
         FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute([$id]);

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $stmt->fetchAll(),
    ], $equipement['reference'] . ' ' . $equipement['designation']);
}

function action_formulaire(): void
{
    afficherFormulaire(connecter(), ['equipement' => $_GET['equipement'] ?? '']);
}

function afficherFormulaire(PDO $pdo, array $saisie, array $erreurs = []): void
{
    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation"
    )->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'erreurs'     => $erreurs,
        'saisie'      => $saisie + [
            'emprunteur' => '', 'email' => '', 'equipement' => '',
            'date_sortie' => '', 'date_retour' => '', 'remarques' => '',
        ],
    ], "Nouveau prêt");
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $saisie = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $saisie[$champ] = trim($_POST[$champ] ?? '');
    }
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($saisie['email'] === '') {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if ($saisie['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if ($saisie['date_retour'] === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($saisie['date_sortie'] !== '' && $saisie['date_retour'] !== ''
        && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'La date de retour prévue ne peut pas être antérieure à la date de sortie.';
    }

    if ($saisie['equipement'] === '') {
        $erreurs[] = 'Vous devez choisir un équipement.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $stmt->execute([$saisie['equipement']]);
        if ($stmt->fetch() === false) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([
                $saisie['equipement'],
                $saisie['emprunteur'],
                $saisie['email'],
                $saisie['date_sortie'],
                $saisie['date_retour'],
                $saisie['remarques'],
            ]);

            $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")
                ->execute([$saisie['equipement']]);

            $pdo->commit();
            flash('Prêt enregistré.');
            rediriger('/equipements/' . (int) $saisie['equipement']);
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement. Veuillez réessayer.";
        }
    }

    afficherFormulaire($pdo, $saisie, $erreurs);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
    $stmt->execute([$id]);
    $equipementId = $stmt->fetchColumn();

    if ($equipementId === false) {
        erreur(404, 'Prêt en cours introuvable.');
        return;
    }

    try {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime') WHERE id = ?")
            ->execute([$id]);
        $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")
            ->execute([$equipementId]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        erreur(500, "Le retour n'a pas pu être enregistré.");
        return;
    }

    flash('Retour enregistré.');
    rediriger('/equipements/' . (int) $equipementId);
}