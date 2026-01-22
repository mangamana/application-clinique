<?php
session_start();
require_once "../models/RendezVous.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/auth/login.php");
    exit();
}

$rvModel = new RendezVous();

// Ajouter
if (isset($_POST['action']) && $_POST['action'] == 'ajouter') {
    $rvModel->create(
        $_POST['date_rdv'],
        $_POST['heure_rdv'],
        $_POST['patient_id'],
        $_POST['medecin_id']
    );
    header("Location: ../views/rendezvous/liste.php");
    exit();
}

// Supprimer
if (isset($_GET['delete'])) {
    $rvModel->delete($_GET['delete']);
    header("Location: ../views/rendezvous/liste.php");
    exit();
}
