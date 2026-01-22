<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../../models/Patient.php";
$patientModel = new Patient();
$patients = $patientModel->getAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Liste des patients</h3>

    <a href="ajouter.php" class="btn btn-primary mb-3">Ajouter un patient</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Âge</th>
                <th>Sexe</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $p) : ?>
                <tr>
                    <td><?= $p['nom'] ?></td>
                    <td><?= $p['prenom'] ?></td>
                    <td><?= $p['age'] ?></td>
                    <td><?= $p['sexe'] ?></td>
                    <td><?= $p['contact'] ?></td>
                    <td>
                        <a href="../../controllers/PatientController.php?delete=<?= $p['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer ce patient ?')">
                           Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="../dashboard.php" class="btn btn-secondary">Retour dashboard</a>
</div>

</body>
</html>
