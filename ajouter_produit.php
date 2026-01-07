<?php

require_once __DIR__ . "/../../Database.php"; 

$sql_cat = "SELECT * FROM categories";
$stmt_cat = $conn->prepare($sql_cat);
$stmt_cat->execute();
$categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];

    $sql = "INSERT INTO produits (name, description, prix, quantite, categorie_id)
            VALUES (:name, :description, :prix, :quantite, :categorie_id)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':prix', $prix);
    $stmt->bindParam(':quantite', $quantite);
    $stmt->bindParam(':categorie_id', $categorie_id);

    if ($stmt->execute()) {
        header("Location: liste_produit.php");
        exit;
    } else {
        echo "Erreur lors de l'ajout du produit.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center text-violet mb-4" >Ajouter un produit</h1>
    <form method="post" class="card p-4 shadow" style="max-width: 600px; margin:auto;">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <input type="text" name="description" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prix</label>
            <input type="number" step="0.01" name="prix" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Catégorie</label>
            <select name="categorie_id" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">Ajouter</button>
        <a href="liste_produit.php" class="btn btn-secondary w-100 mt-2">Retour à la liste</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>