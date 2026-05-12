<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

$id = $_GET['id'] ?? 0;

// récupérer catégorie
$cat = $conn->query("SELECT * FROM categories WHERE id=$id");

if($cat->num_rows == 0){
    echo "Catégorie introuvable";
    exit;
}

$c = $cat->fetch_assoc();

// récupérer produits de cette catégorie
$produits = $conn->query("SELECT * FROM produits WHERE categorie_id=$id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Détail catégorie</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="card shadow mb-4">
<div class="card-body">

<h3>📁 Catégorie : <?= $c['label'] ?></h3>
<p><strong>Code :</strong> <?= $c['code'] ?></p>

</div>
</div>

<h4>📦 Produits dans cette catégorie</h4>

<table class="table table-bordered table-striped">

<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prix</th>
    <th>Quantité</th>
</tr>

<?php
if($produits->num_rows == 0){
    echo "<tr><td colspan='4' class='text-center'>Aucun produit</td></tr>";
} else {
    while($p = $produits->fetch_assoc()){
        echo "<tr>
            <td>{$p['id']}</td>
            <td>{$p['nom']}</td>
            <td>{$p['prix']} FCFA</td>
            <td>{$p['quantite']}</td>
        </tr>";
    }
}
?>

</table>

<a href="index.php" class="btn btn-secondary">⬅ Retour</a>

</body>
</html>