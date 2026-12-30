<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

  <header class="header">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false"
                aria-label="Afficher ou masquer le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" href="<?= url('/') ?>">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>" href="<?= url('/equipements') ?>">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
<?php if ($flash !== null): ?>
  <div class="container mt-3">
    <div class="alert alert-success mb-0" role="alert"><?= e($flash) ?></div>
  </div>
<?php endif; ?>
<?= $contenu ?>

  <footer class="footer border-top py-3 text-center text-body-secondary small">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
