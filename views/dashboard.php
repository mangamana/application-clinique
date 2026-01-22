<?php
session_start();

// Sécurité : vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">
            Clinique | Dashboard
        </span>

        <a href="../controllers/AuthController.php?logout=1"
           class="btn btn-danger btn-sm">
            Déconnexion
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h3>
        Bienvenue
        <?= $_SESSION['prenom'] . " " . $_SESSION['nom']; ?>
    </h3>

    <p class="text-muted">
        Rôle : <?= $_SESSION['role']; ?>
    </p>

    <hr>

    <!-- Contenu selon le rôle -->
    <?php if ($_SESSION['role'] == 'admin') : ?>
        <div class="alert alert-primary">
            Accès administrateur
        </div>
    <?php endif; ?>

    <?php if ($_SESSION['role'] == 'medecin') : ?>
        <div class="alert alert-success">
            Accès médecin
        </div>
    <?php endif; ?>

    <?php if ($_SESSION['role'] == 'secretaire') : ?>
        <div class="alert alert-warning">
            Accès secrétaire
        </div>
    <?php endif; ?>

</div>

</body>
</html>
