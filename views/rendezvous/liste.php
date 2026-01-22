<?php
session_start();
require_once "../../models/RendezVous.php";
$rv = new RendezVous();
$rendezvous = $rv->getAll();
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3>Liste des rendez-vous</h3>

<a href="ajouter.php" class="btn btn-primary mb-3">Nouveau RDV</a>

<table class="table table-bordered">
<tr>
<th>Date</th><th>Heure</th><th>Patient</th><th>Action</th>
</tr>
<?php foreach ($rendezvous as $r): ?>
<tr>
<td><?= $r['date_rdv'] ?></td>
<td><?= $r['heure_rdv'] ?></td>
<td><?= $r['patient_prenom']." ".$r['patient_nom'] ?></td>
<td>
<a href="../../controllers/RendezVousController.php?delete=<?= $r['id'] ?>"
   class="btn btn-danger btn-sm">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<a href="../dashboard.php" class="btn btn-secondary">Dashboard</a>
</div>
</body>
</html>
