<?php
session_start(); 

define('ADMIN_USER', 'admin');     
define('ADMIN_PASS', '1234');       

// Login
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username === ADMIN_USER && $password === ADMIN_PASS){
        $_SESSION['user_role'] = 'admin';
        $_SESSION['username'] = $username;
        header("Location: Admin.php");
        exit;
    } else {
        $error = "Identifiant ou mot de passe incorrect.";
    }
}

if(isset($_GET['logout'])){
    session_destroy();
   
    header("Location: ../accueil.php");
    exit;
}

function checkAdmin(){
    if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
        header("Location: login.php");
        exit;
    }
}
?>