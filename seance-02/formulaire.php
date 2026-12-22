<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
              <a class="nav-link" href="liste.html">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
            </li>
          </ul>
        </div>

      </div>
    </nav>
  </header>

  <!-- Contenu centré dans un conteneur, marges verticales my-4 -->
  <main id="main-content" class="container my-4 flex-grow-1">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 col-lg-8">

        <h1 class="mb-4">Nouveau prêt</h1>

        <!-- g-3 : même espace (1 rem) entre tous les champs -->
        <form action="#" method="post" class="row g-3">

          <div class="col-12">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
          </div>

          <div class="col-12">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>

          <div class="col-12">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
              <option value="VP-001">Vidéoprojecteur</option>
              <option value="CAM-002">Caméra HD</option>
              <option value="LAP-003">Ordinateur portable</option>
            </select>
          </div>

          <!-- Les deux dates : empilées sur mobile, côte à côte dès md -->
          <div class="col-12 col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
          </div>

          <div class="col-12 col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" required>
          </div>

          <div class="col-12">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
          </div>

          <!-- Bouton principal plein -->
          <div class="col-12">
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
          </div>

        </form>

      </div>
    </div>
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