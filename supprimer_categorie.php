<?php

require_once "c:/wamp64/www/DEV WEB PHP/gestion_produits/Database.php";

if (!isset($_GET['id'])) {
    header("Location: liste_categorie.php");
    exit;
}

$id = $_GET['id'];


$sql_check = "SELECT COUNT(*) AS total FROM produits WHERE categorie_id=:id";
$stmt = $conn->prepare($sql_check);
$stmt->bindParam(':id', $id);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data['total'] > 0) {
    echo "Impossible de supprimer cette catégorie : des produits y sont associés.";
    exit;
}

// Supprimer la catégorie
$sql = "DELETE FROM categories WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
if ($stmt->execute()) {
    header("Location: liste_categorie.php");
    exit;
} else {
    echo "Erreur lors de la suppression.";
}
?>