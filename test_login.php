<?php
// Simple test login page without redirects or dependencies
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_id'] = 1;
        echo "Connexion réussie. Vous pouvez maintenant accéder à l'administration.";
        exit;
    } else {
        $errors[] = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Test Login Simple</title>
</head>
<body>
    <h2>Test Login Simple</h2>
    <?php if ($errors): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Nom d'utilisateur: <input type="text" name="username" required></label><br><br>
        <label>Mot de passe: <input type="password" name="password" required></label><br><br>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
