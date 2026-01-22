<?php
require_once "../config/database.php";

class RendezVous {

    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    public function create($date, $heure, $patient_id, $medecin_id) {
        $sql = "INSERT INTO rendez_vous (date_rdv, heure_rdv, patient_id, medecin_id)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$date, $heure, $patient_id, $medecin_id]);
    }

    public function getAll() {
        $sql = "SELECT rv.*, p.nom AS patient_nom, p.prenom AS patient_prenom
                FROM rendez_vous rv
                JOIN patient p ON rv.patient_id = p.id
                ORDER BY rv.date_rdv DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM rendez_vous WHERE id=?");
        return $stmt->execute([$id]);
    }
}
