<?php
/**
 * Page d'accueil - Redirection vers login ou dashboard
 */

require_once 'includes/auth.php';

// Démarrer la session si pas déjà fait (dans auth.php)

$basePath = '/Bibliotheque/'; // Adjust this to your project folder name

// Rediriger selon l'état de connexion
if (isAdminLoggedIn()) {
    header('Location: ' . $basePath . 'admin/dashboard.php');
} else {
    header('Location: ' . $basePath . 'login.php');
}
exit;
?>
