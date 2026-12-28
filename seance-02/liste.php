<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements</title>
</head>
<body>
 <header>
    <h1>Prêt de matériel</h1>
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
    <a class="navbar-brand" href="index.html">Prêt de matériel</a>

    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav">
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

  <main class="container my-4">
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéo projecteur</td><td><span class="badge bg-success">Disponible</span></td>
          <td><a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
        <tr>
          <td>OR-002</td><td>Ordinateur</td><td><span class="badge bg-warning text-dark">Prêté</span></td>
          <td><a href="" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
        <tr>
          <td>IM-003</td><td>Imprimante</td><td><span class="badge bg-danger">En panne</span></td>
          <td><a href="" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
        <tr>
          <td>EP-001</td><td>Ecran projection</td><td><span class="badge bg-success">Disponible</span></td>
          <td><a href="" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
      </tbody>
    </table>
  </main>

  <footer class="text-center text-muted py-3 mt-4">
    <p>© 2026 ITUniversity</p>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>