<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/data/pret.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données.');
}

$emprunteur    = '';
$email         = '';
$equipement    = '';
$date_sortie   = '';
$date_retour   = '';
$remarques     = '';
$erreurs       = [];

$equipementPreselectionne = isset($_GET['equipement']) ? (int)$_GET['equipement'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur  = trim($_POST['emprunteur']  ?? '');
    $email       = trim($_POST['email']       ?? '');
    $equipement  = trim($_POST['equipement']  ?? '');
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques   = trim($_POST['remarques']   ?? '');

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($email === '') {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if ($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }
    if ($date_retour === '') {
        $erreurs[] = "La date de retour prévue est obligatoire.";
    }

    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $erreurs[] = "La date de retour prévue ne peut pas être antérieure à la date de sortie.";
    }

    if ($equipement === '') {
        $erreurs[] = "Vous devez choisir un équipement.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'"
        );
        $stmt->execute([$equipement]);
        if ($stmt->fetch() === false) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $equipement,
                $emprunteur,
                $email,
                $date_sortie,
                $date_retour,
                $remarques,
            ]);

            $stmt2 = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = ?"
            );
            $stmt2->execute([$equipement]);

            $pdo->commit();

            header('Location: detail.php?id=' . (int)$equipement);
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement. Veuillez réessayer.";
        }
    }
}

$stmt = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation"
);
$equipements = $stmt->fetchAll();

$equipementSelectionne = $equipement !== '' ? (int)$equipement : $equipementPreselectionne;

$pageTitle = 'Nouveau prêt';
$activeNav = 'nouveau';
require __DIR__ . '/inc/header.php';
?>

  <main id="main-content" class="container my-4 flex-grow-1">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 col-lg-8">

        <h1 class="mb-4">Nouveau prêt</h1>

        <?php if (!empty($erreurs)): ?>
          <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
              <?php foreach ($erreurs as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="formulaire.php" method="post" class="row g-3">

          <div class="col-12">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur"
                   value="<?= e($emprunteur) ?>" required>
          </div>

          <div class="col-12">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= e($email) ?>" required>
          </div>

          <div class="col-12">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
              <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int)$eq['id'] ?>"
                  <?= ($equipementSelectionne === (int)$eq['id']) ? 'selected' : '' ?>>
                  <?= e($eq['designation']) ?>
                  (<?= e($eq['reference']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                   value="<?= e($date_sortie) ?>" required>
          </div>

          <div class="col-12 col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour"
                   value="<?= e($date_retour) ?>" required>
          </div>

          <div class="col-12">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
          </div>

        </form>

      </div>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>