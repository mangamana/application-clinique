<?php
session_start();

// Si l'utilisateur est connecté → dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: views/dashboard.php");
    exit();
}

// Sinon → page de connexion
header("Location: views/auth/login.php");
exit();
