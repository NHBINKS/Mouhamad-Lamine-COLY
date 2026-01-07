<?php
require_once "c:/wamp64/www/DEV WEB PHP/gestion_produits/Database.php";

if (isset($_POST['submit'])) {
    $nom_complet = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = 'user';

    $check_sql = "SELECT * FROM utilisateur WHERE email = :email";
    $stmt = $conn->prepare($check_sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing_user) {
        $erreur = "Cet email est déjà utilisé !";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO utilisateur (nom_complet, email, password, role)
                VALUES (:nom_complet, :email, :password, :role)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':username', $nom_complet);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':role', $role);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit;
        } else {
            $erreur = "Erreur lors de l'inscription !";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="accueil.php">Gestion Produits</a>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card p-4 shadow" style="width: 400px;">
    <h3 class="text-center mb-3" style="color: var(--violet);">Inscription</h3>

    <?php if(isset($erreur)) echo "<div class='alert alert-danger'>$erreur</div>"; ?>

    <form method="post">
      <div class="mb-3">
        <label>Nom complet</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" name="submit" class="btn btn-primary w-100">S'inscrire</button>
    </form>

    <p class="text-center mt-3">Déjà inscrit ? <a href="login.php" style="color: var(--violet);">Connexion</a></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>