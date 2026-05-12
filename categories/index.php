<?php
include("../config/db.php");

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$search = $_GET['search'] ?? "";
$search = $conn->real_escape_string($search);

$start = ($page - 1) * $limit;

// 📦 DATA
$sql = "SELECT * FROM categories 
        WHERE code LIKE '%$search%' 
        OR label LIKE '%$search%' 
        ORDER BY id DESC
        LIMIT $start, $limit";

$res = $conn->query($sql);

// 📊 TOTAL
$total_sql = "SELECT COUNT(*) as total FROM categories 
              WHERE code LIKE '%$search%' 
              OR label LIKE '%$search%'";
$total = $conn->query($total_sql)->fetch_assoc()['total'];
$pages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html>
<head>
<title>Catégories</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICONS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background: #f4f6fb;
}

/* CARD STYLE */
.card{
    border: none;
    border-radius: 15px;
}

/* TITLE */
.title{
    font-weight: bold;
    font-size: 24px;
}

/* BUTTONS */
.btn{
    border-radius: 10px;
}

/* TABLE */
.table thead{
    background: #212529;
    color: white;
}

.table tbody tr:hover{
    background: #f1f3f6;
}

/* SEARCH BAR */
.search-box{
    border-radius: 10px;
    padding: 10px;
}


</style>
<style>
body {
    background: #f4f6f9;
}

.card {
    border-radius: 15px;
}

.table thead {
    background: #2a5298;
    color: white;
}

.btn {
    border-radius: 20px;
}

input.form-control {
    border-radius: 20px;
    padding: 10px;
}
<style>
body {
    background: #f5f7fb;
    font-family: Arial, sans-serif;
}

/* NAVBAR moderne */
.navbar {
    background: linear-gradient(90deg, #1e3c72, #2a5298);
    padding: 12px;
}

.navbar a {
    margin-left: 10px;
}

/* TITRE */
.title {
    font-weight: bold;
    margin: 30px 0;
    color: #333;
}
</style>

</head>

<body>

<!-- NAVBAR -->
   <nav class="navbar navbar-dark mb-4">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">🏪 Supermarché</span>

    <div>
      <a href="/magasin/index.php" class="btn btn-light btn-sm">Accueil</a>
      <a href="/magasin/produits/index.php" class="btn btn-light btn-sm">Produits</a>
      <a href="/magasin/categories/index.php" class="btn btn-light btn-sm">Catégories</a>
    </div>
  </div>
</nav>
<div class="container">

<div class="card shadow p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div class="title">
            📁 Liste des catégories
        </div>

        <a href="ajouter.php" class="btn btn-success">
            <i class="fa fa-plus"></i> Ajouter
        </a>

    </div>

    <!-- SEARCH -->
     <form method="GET" class="mb-3">
  <div class="input-group">
    <span class="input-group-text">🔍</span>
    <input type="text" name="search" class="form-control"
           value="<?= htmlspecialchars($search) ?>"
           placeholder="Rechercher une catégorie...">
    <button class="btn btn-primary">Rechercher</button>
  </div>
</form>
    

    <!-- TABLE -->
    <div class="table-responsive">
    

       <table class="table table-hover text-center align-middle shadow-sm">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>Code</th>
  <th>Label</th>
  <th>Actions</th>
</tr>
</thead>

        <tbody>
        <?php while($c = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><span class="badge bg-dark"><?= $c['code'] ?></span></td>
            <td><?= $c['label'] ?></td>
            <td>

                <a href="modifier.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">
                     Modifier
                </a>

                <a href="supprimer.php?id=<?= $c['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Supprimer cette catégorie ?')">
                     Supprimer
                </a>

            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>

    </table>
    </div>

    <!-- PAGINATION -->
    <nav>
        <ul class="pagination justify-content-center">

        <?php for($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>

        </ul>
    </nav>

</div>

</div>

</body>
</html>