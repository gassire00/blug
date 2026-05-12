<?php
include("config/db.php");

// 📊 Statistiques
$nbProduits = $conn->query("SELECT COUNT(*) as total FROM produits")->fetch_assoc()['total'];
$nbCategories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
?>
<?php if($search != ''): ?>
    <p>Résultat pour : <strong><?= $search ?></strong></p>
<?php endif; ?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Supermarché</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

/* Navbar */
.navbar {
    background: rgba(0,0,0,0.3);
}

/* Cards */
.card {
    border-radius: 20px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px);
}

/* Buttons */
.btn-custom {
    border-radius: 30px;
}
</style>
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

/* CARDS MODERNES */
.card-custom {
    border: none;
    border-radius: 20px;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-custom:hover {
    transform: translateY(-10px);
}

/* ICONS */
.icon-box {
    font-size: 40px;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<!-- 🔝 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold" href="#">🏪 Supermarché</a>

    <div class="ms-auto">
        <a href="produits/index.php" class="btn btn-light btn-sm me-2">Produits</a>
        <a href="categories/index.php" class="btn btn-light btn-sm">Catégories</a>
    </div>
</nav>



    <div class="container mt-5">

<h2 class="text-center title">📊 Tableau de bord Supermarché</h2>

<div class="row mt-4">

    <div class="col-md-6 mb-4">
        <div class="card card-custom text-center p-4">
            <div class="icon-box text-primary">📦</div>
            <h4>Produits</h4>
            <h1><?= $nbProduits ?></h1>
            <a href="produits/index.php" class="btn btn-primary mt-3 px-4">Voir</a>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card card-custom text-center p-4">
            <div class="icon-box text-success">📁</div>
            <h4>Catégories</h4>
            <h1><?= $nbCategories ?></h1>
            <a href="categories/index.php" class="btn btn-success mt-3 px-4">Voir</a>
        </div>
    </div>

</div>



</div>

</body>
</html>