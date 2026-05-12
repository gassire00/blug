<?php
include("../config/db.php");

// 🔢 Pagination
$limite = 5;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $limite;

// 🔍 Nombre total de produits
$totalRes = $conn->query("SELECT COUNT(*) as total FROM produits");
$total = $totalRes->fetch_assoc()['total'];

$totalPages = ceil($total / $limite);

// 📦 Récupération des produits (du plus récent au plus ancien)
$sql = "SELECT p.*, c.label 
        FROM produits p
        LEFT JOIN categories c ON p.categorie_id = c.id
        ORDER BY p.id DESC
        LIMIT $limite OFFSET $offset";

$result = $conn->query($sql);
// RECHERCHE 
$search = $_GET['search'] ?? '';
$categorie = $_GET['categorie'] ?? '';

$sql = "SELECT p.*, c.label 
        FROM produits p
        LEFT JOIN categories c ON p.categorie_id = c.id
        WHERE 1=1";

// 🔍 recherche nom
if(!empty($search)){
    $sql .= " AND p.nom LIKE '%$search%'";
}

// 📂 filtre catégorie
if(!empty($categorie)){
    $sql .= " AND p.categorie_id = $categorie";
}

// 🔽 tri + pagination
$sql .= " ORDER BY p.id DESC LIMIT $limite OFFSET $offset";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Produits</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f4f6f9;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #1e3c72, #2a5298);
}

/* TITRE */
.page-title {
    font-weight: bold;
    margin: 20px 0;
}

/* CARD HEADER */
.card-box {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* TABLE */
.table thead {
    background: #2a5298;
    color: white;
}

.table tbody tr:hover {
    background: #f1f5ff;
}

/* BOUTONS */
.btn {
    border-radius: 20px;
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


<body class="container mt-5">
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

<<div class="card-box mb-3">

<form method="GET" class="row g-2">

    <div class="col-md-5">
        <input type="text" name="search" class="form-control"
               placeholder="🔍 Rechercher un produit..."
               value="<?= $_GET['search'] ?? '' ?>">
    </div>

    <div class="col-md-4">
        <select name="categorie" class="form-control">
            <option value="">📂 Toutes les catégories</option>
            <?php
            $cats = $conn->query("SELECT * FROM categories");
            while($c = $cats->fetch_assoc()){
                $selected = (($_GET['categorie'] ?? '') == $c['id']) ? 'selected' : '';
                echo "<option value='{$c['id']}' $selected>{$c['label']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">Rechercher</button>
    </div>

</form>

</div>
    

</form>




<div class="card-box">

<h3 class="page-title">📦 Liste des produits</h3>

<a href="ajouter.php" class="btn btn-success mb-3">➕ Ajouter produit</a>

<table class="table table-hover text-center align-middle">
<thead>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Catégorie</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php
if($result->num_rows == 0){
    echo "<tr><td colspan='6'>Aucun produit trouvé</td></tr>";
} else {
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nom']}</td>
            <td>{$row['prix']} FCFA</td>
            <td>{$row['quantite']}</td>
            <td>{$row['label']}</td>
            <td>
                <a href='detail.php?id={$row['id']}' class='btn btn-info btn-sm'>Détails</a>
                <a href='modifier.php?id={$row['id']}' class='btn btn-warning btn-sm'>Modifier</a>
                <a href='supprimer.php?id={$row['id']}' class='btn btn-danger btn-sm'
                   onclick=\"return confirm('Supprimer ce produit ?')\">Supprime</a>
            </td>
        </tr>";
    }
}
?>

</tbody>
</table>

</div>

<!-- 🔢 Pagination -->
<nav class="mt-3">
<ul class="pagination justify-content-center">

<?php for($i=1; $i<=$totalPages; $i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
    <a class="page-link" href="?page=<?= $i ?>&search=<?= $_GET['search'] ?? '' ?>&categorie=<?= $_GET['categorie'] ?? '' ?>">
        <?= $i ?>
    </a>
</li>
<?php endfor; ?>

</ul>
</nav>

</body>
</html>