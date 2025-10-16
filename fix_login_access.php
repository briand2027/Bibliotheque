<?php
/**
 * Script de correction pour accès et saisie correcte sur la page login.php
 * Ce script corrige les redirections et propose un formulaire simple pour tester la connexion admin.
 */

session_start();

require_once 'includes/auth.php';

// Définir le chemin de base du projet
$basePath = '/Bibliotheque/';

// Forcer la redirection correcte vers login.php si accès direct à la racine
if ($_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '/index.php') {
    header('Location: ' . $basePath . 'login.php');
    exit;
}

// Traitement du formulaire de connexion simplifié
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $errors[] = "Veuillez remplir tous les champs.";
    } else {
        if (loginAdmin($username, $password)) {
            header('Location: ' . $basePath . 'admin/dashboard.php');
            exit;
        } else {
            $errors[] = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Correction Accès Login - Bibliothèque</title>
</head>
<body>
    <h2>Connexion Administrateur (Formulaire simplifié)</h2>
    <?php if ($errors): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Nom d'utilisateur: <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required></label><br><br>
        <label>Mot de passe: <input type="password" name="password" required></label><br><br>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
