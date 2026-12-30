<?php $couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger']; ?>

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
