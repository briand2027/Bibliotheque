<?php
/**
 * Gestion de l'authentification admin
 * Connexion, déconnexion, vérification session
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

/**
 * Vérifier si l'administrateur est connecté
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Tenter la connexion avec nom d'utilisateur et mot de passe
 */
function loginAdmin($username, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT id, mot_de_passe FROM administrateurs WHERE nom_utilisateur = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['mot_de_passe'])) {
        // Authentification réussie
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $username;
        return true;
    }
    return false;
}

/**
 * Déconnexion de l'administrateur
 */
function logoutAdmin() {
    session_unset();
    session_destroy();
}

/**
 * Protéger une page admin en redirigeant si non connecté
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        $basePath = '/Bibliotheque/';
        header('Location: ' . $basePath . 'login.php');
        exit;
    }
}
?>
