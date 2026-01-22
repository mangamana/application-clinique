<?php
require_once "../config/database.php";

class Utilisateur {

    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    // Récupérer un utilisateur par email
    public function getByEmail($email) {
        $sql = "SELECT * FROM utilisateur WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Connexion (login)
    public function login($email, $mot_de_passe) {
        $user = $this->getByEmail($email);

        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            return $user;
        }
        return false;
    }

    // Ajouter un utilisateur
    public function create($nom, $prenom, $email, $mot_de_passe, $role) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nom, $prenom, $email, $hash, $role]);
    }
}
