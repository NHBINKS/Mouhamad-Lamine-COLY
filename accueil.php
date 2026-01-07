<?php
require_once "c:/wamp64/www/DEV WEB PHP/gestion_produits/Database.php";

$sql = "SELECT produits.*, categories.name AS categorie_name 
        FROM produits 
        LEFT JOIN categories ON produits.categorie_id = categories.id";
$stmt = $conn->prepare($sql);
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Catalogue des produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .table thead { background-color: #6f42c1; color: white; } 
        .table-striped tbody tr:nth-of-type(odd) { background-color: #f8f9fa; } 
        h1 { color: #6f42c1; font-size: 3rem; text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1>Catalogue des produits</h1>
    <div class="text-center mb-4">
        <a href="../login.php" class="btn btn-dark">Se connecter</a>
    </div>
    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Catégorie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($produits as $prod): ?>
            <tr>
                <td><a href="details_produit.php?id=<?= $prod['id'] ?>"><?= htmlspecialchars($prod['name']) ?></a></td>
                <td><?= htmlspecialchars($prod['description']) ?></td>
                <td><?= $prod['prix'] ?></td>
                <td><?= $prod['quantite'] ?></td>
                <td><?= $prod['categorie_name'] ?: 'Non assignée' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>