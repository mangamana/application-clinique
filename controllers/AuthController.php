<?php
session_start();

require_once "../models/Utilisateur.php";

class AuthController {

    // Connexion
    public function login() {

        if (isset($_POST['email']) && isset($_POST['mot_de_passe'])) {

            $email = $_POST['email'];
            $mot_de_passe = $_POST['mot_de_passe'];

            $utilisateurModel = new Utilisateur();
            $user = $utilisateurModel->login($email, $mot_de_passe);

            if ($user) {
                // Création de la session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['role'] = $user['role'];

                // Redirection selon le rôle
                header("Location: ../views/dashboard.php");
                exit();
            } else {
                // Échec de connexion
                header("Location: ../views/auth/login.php?error=1");
                exit();
            }
        }
    }

    // Déconnexion
    public function logout() {
        session_destroy();
        header("Location: ../views/auth/login.php");
        exit();
    }
}
