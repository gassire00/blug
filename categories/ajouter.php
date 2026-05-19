<?php
include("../config/db.php");

if(isset($_POST['submit'])){

    $code = trim($_POST['code'] ?? "");
    $label = trim($_POST['label'] ?? "");

    if(empty($code) || empty($label)){
        echo "❌ Tous les champs sont obligatoires";
        exit;
    }

    if(preg_match('/[0-9]/', $label)){
        echo "❌ Pas de chiffres dans le label";
        exit;
    }

    $conn->query("INSERT INTO categories(code, label) VALUES('$code', '$label')");

    header("Location: index.php");
    exit;
}
?>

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

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="container mt-5">
  

<h3>Ajouter catégorie</h3>

<form method="POST">

<input type="text" name="code" placeholder="Code" class="form-control mb-2" required>

<input type="text" name="label" placeholder="Label" class="form-control mb-2" required>

<button type="submit" name="submit" class="btn btn-success">Ajouter</button>

</form>

</body>
</html>