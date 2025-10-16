<?php
/**
 * Script d'installation de la plateforme de gestion de bibliothèque
 * Crée la base de données, les tables, l'admin par défaut et génère config.php
 */

session_start();

// Vérifier si déjà installé
if (file_exists('config.php')) {
    die("La plateforme est déjà installée. Supprimez config.php pour réinstaller.");
}

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = sanitize($_POST['db_host'] ?? 'localhost');
    $db_user = sanitize($_POST['db_user'] ?? 'root');
    $db_pass = $_POST['db_pass'] ?? '';
    $db_name = sanitize($_POST['db_name'] ?? 'bibliotheque');

    $admin_username = sanitize($_POST['admin_username'] ?? 'admin');
    $admin_email = sanitize($_POST['admin_email'] ?? 'admin@bibliotheque.fr');
    $admin_password = $_POST['admin_password'] ?? 'admin123';

    if (empty($admin_username) || empty($admin_email) || empty($admin_password)) {
        $message = "Veuillez remplir tous les champs.";
    } elseif (!isValidEmail($admin_email)) {
        $message = "Adresse email invalide.";
    } else {
        try {
            // Connexion à MySQL sans base
            $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Créer la base si elle n'existe pas
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // Sélectionner la base
            $pdo->exec("USE `$db_name`");

            // Charger le schéma SQL
            $schema = file_get_contents('sql/schema.sql');

            // DEBUG: écrire le contenu original du schéma
            file_put_contents('install_debug_before.sql', $schema);

            // Supprimer les tables existantes pour éviter erreurs "table exists"
            $tables = ['prets', 'administrateurs', 'personnel', 'membres', 'livres', 'auteurs', 'categories'];
            foreach ($tables as $table) {
                $pdo->exec("DROP TABLE IF EXISTS `$table`");
            }

            // Remplacer l'insertion admin par défaut
            $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

            $schema_replaced = preg_replace_callback(
                "/INSERT INTO administrateurs \(nom_utilisateur, mot_de_passe, email\) VALUES\s*\(\s*'admin',\s*'[^']*',\s*'[^']*'\s*\);/s",
                function ($matches) use ($admin_username, $hashed_password, $admin_email) {
                    // Échapper les apostrophes dans les valeurs
                    $user = str_replace("'", "''", $admin_username);
                    $pass = str_replace("'", "''", $hashed_password);
                    $email = str_replace("'", "''", $admin_email);
                    return "INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email) VALUES ('$user', '$pass', '$email');";
                },
                $schema
            );

            // DEBUG: écrire le contenu modifié du schéma
            file_put_contents('install_debug_after.sql', $schema_replaced);

            // Utiliser le schéma modifié
            $schema = $schema_replaced;

            // Exécuter le schéma

            // DEBUG: afficher le schéma SQL final avant exécution
            file_put_contents('install_debug.sql', $schema);

            $pdo->exec($schema);

            // Générer config.php
            $config_content = "<?php\n";
            $config_content .= "define('DB_HOST', '$db_host');\n";
            $config_content .= "define('DB_USER', '$db_user');\n";
            $config_content .= "define('DB_PASS', '$db_pass');\n";
            $config_content .= "define('DB_NAME', '$db_name');\n";
            $config_content .= "?>";

            file_put_contents('config.php', $config_content);

            $success = true;
            $message = "Installation réussie ! Vous pouvez maintenant accéder à la plateforme.";

        } catch (PDOException $e) {
            $message = "Erreur lors de l'installation : " . $e->getMessage();
        }
    }
}

// Fonctions utilitaires pour install.php
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Installation - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body { background: linear-gradient(135deg, #4CAF50 0%, #2196F3 50%, #E91E63 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { max-width: 600px; width: 100%; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0">Installation de la Plateforme Bibliothèque</h2>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?= $message ?>
                    </div>
                    <a href="index.php" class="btn btn-primary">Accéder à la plateforme</a>
                <?php else: ?>
                    <?php if ($message): ?>
                        <div class="alert alert-danger">
                            <?= $message ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <h4>Configuration de la Base de Données</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="db_host" class="form-label">Hôte DB</label>
                                <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required />
                            </div>
                            <div class="col-md-6">
                                <label for="db_user" class="form-label">Utilisateur DB</label>
                                <input type="text" class="form-control" id="db_user" name="db_user" value="root" required />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="db_pass" class="form-label">Mot de passe DB</label>
                                <input type="password" class="form-control" id="db_pass" name="db_pass" />
                            </div>
                            <div class="col-md-6">
                                <label for="db_name" class="form-label">Nom de la DB</label>
                                <input type="text" class="form-control" id="db_name" name="db_name" value="bibliotheque" required />
                            </div>
                        </div>

                        <h4 class="mt-4">Compte Administrateur</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="admin_username" class="form-label">Nom d'utilisateur</label>
                                <input type="text" class="form-control" id="admin_username" name="admin_username" value="admin" required />
                            </div>
                            <div class="col-md-6">
                                <label for="admin_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="admin_email" name="admin_email" value="admin@bibliotheque.fr" required />
                            </div>
                        </div>
                        <div class="mt-3">
                            <label for="admin_password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="admin_password" name="admin_password" value="admin123" required />
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Installer</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
