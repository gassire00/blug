<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// récupérer catégories
$cats = $conn->query("SELECT * FROM categories");

// ajouter produit
if(isset($_POST['submit'])){

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];

    //cette condition prend charge seulement les lettre et l'espace 
    if(!preg_match("/^[a-zA-ZÀ-ÿ\s\-]+$/", $nom)){
    echo "❌ Nom invalide (lettres seulement)";
    exit;
}

    $sql = "INSERT INTO produits 
    (nom, description, prix, quantite, categorie_id)
    VALUES ('$nom','$description','$prix','$quantite','$categorie_id')";

    if($conn->query($sql)){
        header("Location: index.php");
    } else {
        echo "Erreur: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
  <!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <span class="navbar-brand">Gestion Magasin</span>

    <div>
      <a href="/magasin/index.php" class="btn btn-outline-light">Accueil</a>
      <a href="/magasin/produits/index.php" class="btn btn-outline-light">Produits</a>
      <a href="/magasin/categories/index.php" class="btn btn-outline-light">Catégories</a>
    </div>
  </div>
</nav>

<h3>Ajouter produit</h3>

<form method="POST">

<input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>

<textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

<input type="number" name="prix" class="form-control mb-2" placeholder="Prix" required>

<input type="number" name="quantite" class="form-control mb-2" placeholder="Quantité" required>

<select name="categorie_id" class="form-control mb-2">
<?php while($c = $cats->fetch_assoc()) { ?>
<option value="<?= $c['id'] ?>">
<?= $c['label'] ?>
</option>
<?php } ?>
</select>

<button name="submit" class="btn btn-success">Ajouter</button>

</form>

</body>
</html>