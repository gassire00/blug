<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");
?>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">Gestion Magasin</span>

    <div>
      <a href="/magasin/index.php" class="btn btn-outline-light">Accueil</a>
      <a href="/magasin/produits/index.php" class="btn btn-outline-light">Produits</a>
      <a href="/magasin/categories/index.php" class="btn btn-outline-light">Catégories</a>
    </div>
  </div>
</nav>
<?php
include("../config/db.php");

$id = $_GET['id'];

// récupérer catégorie
$data = $conn->query("SELECT * FROM categories WHERE id=$id")->fetch_assoc();

// mise à jour
if(isset($_POST['update'])){
    $code = $_POST['code'];
    $label = $_POST['label'];

    $conn->query("UPDATE categories SET
        code='$code',
        label='$label'
        WHERE id=$id");

    header("Location: index.php");
}
?>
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


<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  
<h2>Modifier catégorie</h2>

<form method="POST">

<input type="text" name="code" value="<?= $data['code'] ?>" class="form-control mb-2">

<input type="text" name="label" value="<?= $data['label'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-warning">Mettre à jour</button>

</form>

</body>
</html>