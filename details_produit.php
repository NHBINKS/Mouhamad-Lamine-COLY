<?php
require_once __DIR__ . "/../Database.php"; 

if (!isset($_GET['id'])) {
    header("Location: accueil.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT produits.*, categories.name AS categorie_name 
        FROM produits 
        LEFT JOIN categories ON produits.categorie_id = categories.id 
        WHERE produits.id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    echo "Produit non trouvé !";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Détails du produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .card { max-width: 600px; margin:auto; margin-top:50px; border-radius: 10px; }
        .card-header { background-color: #6f42c1; color: white; font-size: 1.5rem; }
        .card-body p { font-size: 1.2rem; }
        a.btn { margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow">
        <div class="card-header text-center">
            <?= htmlspecialchars($produit['name']) ?>
        </div>
        <div class="card-body">
            <p><strong>Description :</strong> <?= htmlspecialchars($produit['description']) ?></p>
            <p><strong>Prix :</strong> <?= $produit['prix'] ?></p>
            <p><strong>Quantité :</strong> <?= $produit['quantite'] ?></p>
            <p><strong>Catégorie :</strong> <?= $produit['categorie_name'] ?: 'Non assignée' ?></p>
            <a href="accueil.php" class="btn btn-dark w-100">Retour au catalogue</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>*