<?php

require_once __DIR__ . "/../../Database.php"; 

if (!isset($_GET['id'])) {
    header("Location: liste_produit.php");
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM produits WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
if ($stmt->execute()) {
    header("Location: liste_produit.php");
    exit;
} else {
    echo "Erreur lors de la suppression du produit.";
}
?>