<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/data/pret.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données.');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(404);
    $erreur = "Équipement introuvable.";
    $equipement = null;
    $prets = [];
} else {
    $stmt = $pdo->prepare(
        "SELECT id, reference, designation, etat FROM equipements WHERE id = ?"
    );
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        http_response_code(404);
        $erreur = "Équipement introuvable.";
        $equipement = null;
        $prets = [];
    } else {
        $stmt = $pdo->prepare(
            "SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
             FROM prets
             WHERE equipement_id = ?
             ORDER BY date_sortie DESC, id DESC"
        );
        $stmt->execute([$id]);
        $prets = $stmt->fetchAll();
    }
}

function badgeEtat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

function formatDate(?string $date): string
{
    if ($date === null || $date === '') {
        return '—';
    }
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return $dt ? $dt->format('d/m/Y') : $date;
}

$pageTitle = $equipement
    ? $equipement['reference'] . ' ' . $equipement['designation']
    : 'Équipement introuvable';
$activeNav = 'equipements';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4 flex-grow-1">

    <a href="liste.php" class="d-inline-block mb-3">← Retour à la liste</a>

    <?php if ($equipement === null): ?>

      <div class="alert alert-danger" role="alert">
        <?= e($erreur ?? "Équipement introuvable.") ?>
      </div>

    <?php else: ?>

      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
            <h1 class="h3 mb-0">
              <?= e($equipement['reference']) ?>
              · <?= e($equipement['designation']) ?>
            </h1>
            <span class="badge rounded-pill <?= badgeEtat($equipement['etat']) ?>">
              <?= e($equipement['etat']) ?>
            </span>
          </div>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int)$equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h5 mb-3">Historique des prêts</h2>

      <?php if (empty($prets)): ?>
        <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($prets as $p): ?>
            <li class="list-group-item">
              <?= e($p['emprunteur']) ?>
              · <?= e(formatDate($p['date_sortie'])) ?>
              → <?= e(formatDate($p['date_retour_prevue'])) ?>
              <?php if ($p['date_retour_effective'] !== null && $p['date_retour_effective'] !== ''): ?>
                <span class="text-body-secondary">
                  (retour effectif : <?= e(formatDate($p['date_retour_effective'])) ?>)
                </span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

    <?php endif; ?>

  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>