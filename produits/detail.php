<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// récupérer ID
$id = $_GET['id'] ?? 0;

// requête avec catégorie
$sql = "SELECT p.*, c.label as categorie
        FROM produits p
        LEFT JOIN categories c ON p.categorie_id = c.id
        WHERE p.id = $id";

$res = $conn->query($sql);

if($res->num_rows == 0){
    echo "Produit introuvable";
    exit;
}

$p = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Détail produit</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="card col-md-6 mx-auto shadow">
<div class="card-body">

<h3 class="mb-3">📦 Détail du produit</h3>

<p><strong>Nom :</strong> <?= $p['nom'] ?></p>
<p><strong>Description :</strong> <?= $p['description'] ?></p>
<p><strong>Prix :</strong> <?= $p['prix'] ?> FCFA</p>
<p><strong>Quantité :</strong> <?= $p['quantite'] ?></p>
<p><strong>Catégorie :</strong> <?= $p['categorie'] ?? '---' ?></p>

<a href="index.php" class="btn btn-secondary">⬅ Retour</a>

</div>
</div>

</body>
</html>