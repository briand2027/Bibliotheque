<?php
/**
 * Déconnexion de l'administrateur
 */

$basePath = '/Bibliotheque/';
require_once 'includes/auth.php';

logoutAdmin();

header('Location: ' . $basePath . 'login.php');
exit;
?>
