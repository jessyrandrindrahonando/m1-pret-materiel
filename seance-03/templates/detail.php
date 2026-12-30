  <main class="container my-4 flex-grow-1">

    <a href="<?= url('/equipements') ?>" class="d-inline-block mb-3">← Retour à la liste</a>


      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
            <h1 class="h3 mb-0">
              <?= e($equipement['reference']) ?>
              · <?= e($equipement['designation']) ?>
            </h1>
            <span class="badge rounded-pill <?= classe_etat($equipement['etat']) ?>">
              <?= e($equipement['etat']) ?>
            </span>
          </div>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= url('/prets/nouveau') ?>?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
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
                <?php else: ?>
                  <form action="<?= url('/prets/' . (int) $p['id'] . '/retour') ?>" method="post" class="d-inline float-end">
                    <button type="submit" class="btn btn-sm btn-outline-success">Retour</button>
                  </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>


  </main>
