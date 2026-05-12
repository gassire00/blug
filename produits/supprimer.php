<?php
include("../config/db.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id == 0){
    echo "ID invalide";
    exit;
}

$stmt = $conn->prepare("DELETE FROM produits WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;
?>