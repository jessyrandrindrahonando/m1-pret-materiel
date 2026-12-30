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

        <form action="<?= url('/prets/nouveau') ?>" method="post" class="row g-3">

          <div class="col-12">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur"
                   value="<?= e($saisie['emprunteur']) ?>" required>
          </div>

          <div class="col-12">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= e($saisie['email']) ?>" required>
          </div>

          <div class="col-12">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
              <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int)$eq['id'] ?>"
                  <?= ((int)$saisie['equipement'] === (int)$eq['id']) ? 'selected' : '' ?>>
                  <?= e($eq['designation']) ?>
                  (<?= e($eq['reference']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                   value="<?= e($saisie['date_sortie']) ?>" required>
          </div>

          <div class="col-12 col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour"
                   value="<?= e($saisie['date_retour']) ?>" required>
          </div>

          <div class="col-12">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
          </div>

        </form>

      </div>
    </div>
  </main>
