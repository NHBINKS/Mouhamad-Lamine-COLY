<?php

require_once __DIR__ . "/../../Database.php"; 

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
    <title>Liste des produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center text-violet mb-4">Liste des produits</h1>
    <a href="ajouter_produit.php" class="btn btn-primary mb-3">Ajouter un produit</a>
    <table class="table table-striped table-bordered bg-light">
        <thead class="bg-violet text-white">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($produits as $prod): ?>
            <tr>
                <td><?= $prod['id'] ?></td>
                <td><?= htmlspecialchars($prod['name']) ?></td>
                <td><?= htmlspecialchars($prod['description']) ?></td>
                <td><?= $prod['prix'] ?></td>
                <td><?= $prod['quantite'] ?></td>
                <td><?= $prod['categorie_name'] ?: 'Non assignée' ?></td>
                <td>
                    <a href="modifier_produit.php?id=<?= $prod['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <a href="supprimer_produit.php?id=<?= $prod['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>