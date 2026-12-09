<?php
require_once __DIR__ . '/newconnection.php';
require_once __DIR__ . '/auth_lookup.php';

class Connexion {
    public function verification_connexion($email, $password) {
        if (!is_string($email) || !is_string($password) || strlen($email)>254 ||
            strlen($password)>256 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password==='') {
            return ['Invalid credentials', ''];
        }
        try {
            $connection = new connection();
            $connection->selectDatabase('courserax');
            $user = verifyAdminAccount($connection->conn, $email, $password);
            if (!$user) return ['Invalid credentials', ''];
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['idadmin'] = $user['id_admin'];
            $_SESSION['email'] = $user['emailAdmin'];
            $_SESSION['prenom'] = $user['firstnameAdmin'];
            $_SESSION['nom'] = $user['lastnameAdmin'];
            header('Location: AdminIterface.php');
            exit();
        } catch (RuntimeException $e) {
            return ['Local demo unavailable', ''];
        }
    }
}
