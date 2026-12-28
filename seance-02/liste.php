<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$q = $_GET['q'] ?? '';

if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);
    $equipements = $stmt->fetchAll();
} else {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}

$pageTitle = 'Équipements';
$activeNav = 'equipements';
require __DIR__ . '/inc/header.php';
?>

  <main class="content container my-4 flex-grow-1">
    <h1 class="mb-4">Équipements</h1>

    <form action="liste.php" method="get" class="row g-2 mb-4">
      <div class="col-12 col-md-8">
        <label for="q" class="form-label">Recherche par désignation</label>
        <input type="text" class="form-control" id="q" name="q" value="<?= e($q) ?>">
      </div>
      <div class="col-12 col-md-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Rechercher</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th scope="col">Référence</th>
            <th scope="col">Désignation</th>
            <th scope="col">État</th>
            <th scope="col" class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><?= e($eq['etat']) ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary"
                   href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>