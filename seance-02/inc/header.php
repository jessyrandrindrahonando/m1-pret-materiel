<?php
if (!function_exists('e')) {
    function e(?string $s): string {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}
$pageTitle = $pageTitle ?? 'Prêt de matériel';
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

  <header class="header">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container">
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false"
                aria-label="Afficher ou masquer le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link <?= $activeNav === 'accueil' ? 'active' : '' ?>" href="index.html">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $activeNav === 'equipements' ? 'active' : '' ?>" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $activeNav === 'nouveau' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>