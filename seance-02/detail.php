<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VP-001 Vidéoprojecteur | Prêt de matériel</title>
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
              <a class="nav-link active" href="liste.html">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
            </li>
          </ul>
        </div>

      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">

    <!-- Lien de retour -->
    <a href="liste.html" class="d-inline-block mb-3">← Retour à la liste</a>

    <!-- Fiche de l'équipement -->
    <div class="card mb-4">
      <div class="card-body">

        <!-- Titre à gauche, pastille d'état à droite -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
          <h1 class="h3 mb-0">VP-001 · Vidéoprojecteur</h1>
          <span class="badge rounded-pill text-bg-success">Disponible</span>
        </div>

        <p class="text-body-secondary">Salle B12 · acheté en 2023</p>

        <!-- Lien vers le formulaire, présenté comme un bouton -->
        <a href="formulaire.html" class="btn btn-primary">Emprunter</a>

      </div>
    </div>

    <!-- Historique -->
    <h2 class="h5 mb-3">Historique des prêts</h2>
    <ul class="list-group">
      <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
      <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
    </ul>

  </main>

  <!-- Pied de page : texte discret, centré, séparé du contenu par un trait -->
  <footer class="footer border-top py-3 text-center text-body-secondary small">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>