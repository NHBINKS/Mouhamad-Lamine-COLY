<?php
require_once "Database.php"; 
function checkAdmin(){
    if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
        header("Location: login.php");
        exit;
    }
} 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tableau de bord Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color:#fff; }
        .card-header { background-color: #6f42c1; color:#fff; }
        .btn-primary { background-color:#6f42c1; border-color:#6f42c1; }
        .btn-primary:hover { background-color:#5930a0; border-color:#5930a0; }
        .btn-success { background-color:#00b894; border-color:#00b894; }
        .btn-success:hover { background-color:#01997a; border-color:#01997a; }
        table th { background-color:#6f42c1; color:#fff; }
        table tr:nth-child(even) { background-color:#1f1f1f; }
        table tr:nth-child(odd) { background-color:#2a2a2a; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center mb-4">Tableau de bord Administrateur</h1>

    <div class="text-end mb-4">

        <a href="authentification.php?logout=1" class="btn btn-danger">Se déconnecter</a>
    </div>

    <div class="row">
       
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header">Catégories</div>
                <div class="card-body">
                    <a href="categories/ajouter_categorie.php" class="btn btn-primary mb-3 w-100">Ajouter Catégorie</a>
                    <table class="table table-bordered text-center text-white">
                        <thead>
                            <tr><th>ID</th><th>Nom</th><th>Description</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM categories");
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['description']}</td>
                                  </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header">Produits</div>
                <div class="card-body">
                    <!-- Lien vers ajouter_produit.php -->
                    <a href="produits/ajouter_produit.php" class="btn btn-primary mb-3 w-100">Ajouter Produit</a>
                    <table class="table table-bordered text-center text-white">
                        <thead>
                            <tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt = $conn->query("SELECT produits.id, produits.name, categories.name AS cat_name, produits.prix 
                                              FROM produits 
                                              LEFT JOIN categories ON produits.categorie_id = categories.id");
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['cat_name']}</td>
                                    <td>{$row['prix']}</td>
                                  </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>