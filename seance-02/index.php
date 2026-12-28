<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// Une seule requête : nombre d'équipements par état
$parEtat = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
               ->fetchAll(PDO::FETCH_KEY_PAIR);

// GROUP BY ne renvoie pas les états sans équipement : on les complète à 0
$parEtat += ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];

$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$pageTitle = 'Tableau de bord';
$activeNav = 'accueil';
require __DIR__ . '/inc/header.php';
?>

  <main class="content container my-4 flex-grow-1">
    <h1 class="mb-4">Tableau de bord</h1>

    <div class="row g-3">
      <?php foreach ($couleurs as $etat => $couleur): ?>
        <div class="col-12 col-md-4">
          <div class="card h-100 text-center border-<?= $couleur ?>">
            <div class="card-body">
              <h2 class="card-title h5"><?= e($etat) ?></h2>
              <p class="display-4 mb-0"><?= (int) $parEtat[$etat] ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <p class="mt-3 text-body-secondary">Total : <?= (int) array_sum($parEtat) ?> équipements</p>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
