<?php
session_start();
require_once "../../models/Patient.php";
$patients = (new Patient())->getAll();
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3>Nouveau rendez-vous</h3>

<form method="POST" action="../../controllers/RendezVousController.php">
<input type="hidden" name="action" value="ajouter">

<label>Date</label>
<input type="date" name="date_rdv" class="form-control" required>

<label>Heure</label>
<input type="time" name="heure_rdv" class="form-control" required>

<label>Patient</label>
<select name="patient_id" class="form-control" required>
<?php foreach ($patients as $p): ?>
<option value="<?= $p['id'] ?>">
<?= $p['prenom']." ".$p['nom'] ?>
</option>
<?php endforeach; ?>
</select>

<input type="hidden" name="medecin_id" value="<?= $_SESSION['user_id'] ?>">

<button class="btn btn-success mt-3">Enregistrer</button>
</form>
</div>
</body>
</html>
