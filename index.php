<?php
include("config/db.php");

// ✅ Définir la variable search pour éviter l'erreur
$search = $_GET['search'] ?? '';

// 📊 Statistiques
$nbProduits = $conn->query("SELECT COUNT(*) as total FROM produits")->fetch_assoc()['total'];
$nbCategories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
?>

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

<h2 class="text-center mb-4">📊 Tableau de bord</h2>

<!-- 🔍 Barre de recherche -->
<form method="GET" class="d-flex justify-content-center mb-4">
    <input type="text" name="search" class="form-control w-50 me-2"
           placeholder="Rechercher..."
           value="<?= htmlspecialchars($search) ?>">
    <button class="btn btn-light">🔍</button>
</form>

<?php if($search != ''): ?>
    <p class="text-center">Résultat pour : <strong><?= htmlspecialchars($search) ?></strong></p>
<?php endif; ?>

<div class="row">

    <!-- Produits -->
    <div class="col-md-6 mb-4">
        <div class="card shadow p-4 text-center bg-white text-dark">
            <i class="fa fa-box fa-3x text-primary mb-3"></i>
            <h4>Produits</h4>
            <h1><?= $nbProduits ?></h1>
            <a href="produits/index.php" class="btn btn-primary btn-custom mt-3">Voir</a>
        </div>
    </div>

    <!-- Catégories -->
    <div class="col-md-6 mb-4">
        <div class="card shadow p-4 text-center bg-white text-dark">
            <i class="fa fa-folder fa-3x text-success mb-3"></i>
            <h4>Catégories</h4>
            <h1><?= $nbCategories ?></h1>
            <a href="categories/index.php" class="btn btn-success btn-custom mt-3">Voir</a>
        </div>
    </div>

</div>

</div>

</body>
</html>