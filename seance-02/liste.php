<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

  <header class="header">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container">

        <!-- Marque -->
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>

        <!-- Bouton de repli (mobile) -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false"
                aria-label="Afficher ou masquer le menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Bloc qui se replie -->
        <div class="collapse navbar-collapse" id="menuPrincipal">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.html">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
            </li>
          </ul>
        </div>

      </div>
    </nav>
  </header>

  <!-- Contenu centré dans un conteneur, marges verticales my-4 -->
  <main class="content container my-4 flex-grow-1">
    <h1 class="mb-4">Équipements</h1>

    <!-- table-responsive : défilement horizontal si l'écran est trop étroit -->
    <div class="table-responsive">
      <?php
      require __DIR__ . '/inc/db.php';

      $pdo = connecter();
      $equipements = $pdo->___('SELECT * FROM equipements ORDER BY reference')->___();
      ?>
      <!-- ... en-tête et navigation de la séance 1 ... -->

      <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><?= e($eq['etat']) ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>


  <!-- Pied de page : texte discret, centré, séparé du contenu par un trait -->
  <footer class="footer border-top py-3 text-center text-body-secondary small">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>