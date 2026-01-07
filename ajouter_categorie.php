<?php

require_once "C:/wamp64/www/DEV WEB PHP/gestion_produits/Database.php";    

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);

    if ($stmt->execute()) {
        header("Location: liste_categorie.php");
        exit;
    } else {
        echo "Erreur lors de l'ajout de la catégorie.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter une catégorie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center text-violet mb-4"> <a href="categories/ajouter_categorie.php" class="btn btn-primary mb-3 w-100">Ajouter Catégorie</a></h1>
    <form method="post" class="card p-4 shadow" style="max-width: 500px; margin:auto;">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <input type="text" name="description" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">Ajouter</button>
        <a href="liste_categorie.php" class="btn btn-secondary w-100 mt-2">Retour à la liste</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>