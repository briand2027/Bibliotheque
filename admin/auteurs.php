<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$errors = [];
$success = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Traitement des actions CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $errors[] = "Token CSRF invalide.";
    } else {
        $nom = isset($_POST['nom']) ? sanitize($_POST['nom']) : '';
        $prenom = isset($_POST['prenom']) ? sanitize($_POST['prenom']) : '';

        if ($action === 'add') {
            if (!$nom) {
                $errors[] = "Veuillez remplir le nom.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO auteurs (nom, prenom) VALUES (?, ?)");
                $stmt->execute([$nom, $prenom]);
                $success = "Auteur ajouté avec succès.";
                $action = 'list';
            }
        } elseif ($action === 'edit') {
            $id = intval(isset($_POST['id']) ? $_POST['id'] : 0);
            if (!$id || !$nom) {
                $errors[] = "Veuillez remplir le nom.";
            } else {
                $stmt = $pdo->prepare("UPDATE auteurs SET nom=?, prenom=? WHERE id=?");
                $stmt->execute([$nom, $prenom, $id]);
                $success = "Auteur modifié avec succès.";
                $action = 'list';
            }
        }
    }
} elseif ($action === 'delete') {
    $id = intval(isset($_GET['id']) ? $_GET['id'] : 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM auteurs WHERE id=?");
        $stmt->execute([$id]);
        $success = "Auteur supprimé avec succès.";
        $action = 'list';
    }
}

// Récupération des auteurs
$stmt = $pdo->query("SELECT * FROM auteurs ORDER BY nom, prenom");
$auteurs = $stmt->fetchAll();

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion Auteurs - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <button id="sidebarToggleBtn" class="sidebar-toggle-btn" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>
    <h1>Gestion des Auteurs</h1>
    <a href="../logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</header>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Liste des Auteurs</h2>
            <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter un Auteur</a>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($auteurs as $auteur): ?>
                    <tr>
                        <td><?= htmlspecialchars($auteur['nom']) ?></td>
                        <td><?= htmlspecialchars($auteur['prenom']) ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $auteur['id'] ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $auteur['id'] ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <?php
        $auteur = ['id' => '', 'nom' => '', 'prenom' => ''];
        if ($action === 'edit') {
            $id = intval(isset($_GET['id']) ? $_GET['id'] : 0);
            if ($id) {
                $stmt = $pdo->prepare("SELECT * FROM auteurs WHERE id = ?");
                $stmt->execute([$id]);
                $auteur = $stmt->fetch();
                if (!$auteur) {
                    echo "<div class='alert alert-danger'>Auteur non trouvé.</div>";
                    exit;
                }
            }
        }
        ?>
        <h2><?= $action === 'add' ? 'Ajouter un Auteur' : 'Modifier l\'Auteur' ?></h2>
        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>" />
            <input type="hidden" name="action" value="<?= $action === 'add' ? 'add' : 'edit' ?>" />
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $auteur['id'] ?>" />
            <?php endif; ?>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($auteur['nom']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($auteur['prenom']) ?>" />
            </div>
            <button type="submit" class="btn btn-primary"><?= $action === 'add' ? 'Ajouter' : 'Modifier' ?></button>
            <a href="auteurs.php" class="btn btn-secondary ms-2">Annuler</a>
        </form>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
