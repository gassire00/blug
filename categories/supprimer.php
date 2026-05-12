<?php
include("../config/db.php");

$id = intval($_GET['id']);

// 🔍 vérifier s'il y a des produits liés
$res = $conn->query("SELECT COUNT(*) as total FROM produits WHERE categorie_id = $id");
$data = $res->fetch_assoc();

if($data['total'] > 0){
    echo "<div style='color:red; font-weight:bold;'>
            Impossible de supprimer : cette catégorie contient des produits !
          </div>";
    echo "<br><a href='index.php'>⬅ Retour</a>";
    exit;
}

// 🗑 supprimer si vide
$conn->query("DELETE FROM categories WHERE id = $id");

header("Location: index.php");
?>
<?php
include("../config/db.php");

$id = $_GET['id'];

// si confirmation OUI
if(isset($_POST['oui'])){
    $conn->query("DELETE FROM categories WHERE id=$id");
    header("Location: index.php");
}

// si NON
if(isset($_POST['non'])){
    header("Location: index.php");
}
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

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="card shadow col-md-6 mx-auto text-center">
<div class="card-body">

<h4>Confirmation</h4>

<p>Voulez-vous vraiment supprimer cette catégorie ?</p>

<form method="POST">
    <button name="oui" class="btn btn-danger">OUI</button>
    <button name="non" class="btn btn-secondary">NON</button>
</form>

</div>
</div>

</body>
</html>