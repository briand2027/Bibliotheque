<?php
require_once 'includes/db.php';

try {
    $stmt = $pdo->query("SELECT id, nom_utilisateur, mot_de_passe, email FROM administrateurs");
    $admins = $stmt->fetchAll();

    if (!$admins) {
        echo "Aucun administrateur trouvé dans la base de données.";
    } else {
        echo "<h2>Administrateurs dans la base</h2>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Nom d'utilisateur</th><th>Mot de passe hashé</th><th>Email</th></tr>";
        foreach ($admins as $admin) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($admin['id']) . "</td>";
            echo "<td>" . htmlspecialchars($admin['nom_utilisateur']) . "</td>";
            echo "<td>" . htmlspecialchars($admin['mot_de_passe']) . "</td>";
            echo "<td>" . htmlspecialchars($admin['email']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des administrateurs : " . $e->getMessage();
}
?>
