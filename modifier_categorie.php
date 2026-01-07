<?php

require_once "c:/wamp64/www/DEV WEB PHP/gestion_produits/Database.php";

if (!isset($_GET['id'])) {
    header("Location: liste_categorie.php");
    exit;
}

$id = $_GET['id'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "UPDATE categories SET name=:name, description=:description WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header("Location: liste_categorie.php");
        exit;
    } else {
        echo "Erreur lors de la modification.";
    }
}


$sql = "SELECT * FROM categories WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$categorie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$categorie) {
    echo "Catégorie non trouvée";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modifier une catégorie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center text-violet mb-4">Modifier une catégorie</h1>
    <form method="post" class="card p-4 shadow" style="max-width: 500px; margin:auto;">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($categorie['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($categorie['description']) ?>" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">Modifier</button>
        <a href="liste_categorie.php" class="btn btn-secondary w-100 mt-2">Retour à la liste</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>