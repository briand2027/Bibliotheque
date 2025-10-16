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
        $role = isset($_POST['role']) ? sanitize($_POST['role']) : '';
        $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if ($action === 'add') {
            if (!$nom || !$prenom || !$role) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($password && strlen($password) < 6) {
                $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
            } else {
                $hashed_password = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
                $stmt = $pdo->prepare("INSERT INTO personnel (nom, prenom, role, email, mot_de_passe) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nom, $prenom, $role, $email, $hashed_password]);
                $success = "Personnel ajouté avec succès.";
                $action = 'list';
            }
        } elseif ($action === 'edit') {
            $id = intval(isset($_POST['id']) ? $_POST['id'] : 0);
            if (!$id || !$nom || !$prenom || !$role) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($password && strlen($password) < 6) {
                $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
            } else {
                $hashed_password = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
                if ($hashed_password) {
                    $stmt = $pdo->prepare("UPDATE personnel SET nom=?, prenom=?, role=?, email=?, mot_de_passe=? WHERE id=?");
                    $stmt->execute([$nom, $prenom, $role, $email, $hashed_password, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE personnel SET nom=?, prenom=?, role=?, email=? WHERE id=?");
                    $stmt->execute([$nom, $prenom, $role, $email, $id]);
                }
                $success = "Personnel modifié avec succès.";
                $action = 'list';
            }
        }
    }
} elseif ($action === 'delete') {
    $id = intval(isset($_GET['id']) ? $_GET['id'] : 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM personnel WHERE id=?");
        $stmt->execute([$id]);
        $success = "Personnel supprimé avec succès.";
        $action = 'list';
    }
}

// Récupération du personnel
$stmt = $pdo->query("SELECT * FROM personnel ORDER BY nom, prenom");
$personnel = $stmt->fetchAll();

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion Personnel - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <button id="sidebarToggleBtn" class="sidebar-toggle-btn" aria-label="Toggle sidebar">
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </button>
    <h1>Gestion du Personnel</h1>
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
            <h2>Liste du Personnel</h2>
            <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter un Personnel</a>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Rôle</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnel as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= htmlspecialchars($p['prenom']) ?></td>
                        <td><?= htmlspecialchars($p['role']) ?></td>
                        <td><?= htmlspecialchars($p['email']) ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <?php
        $p = ['id' => '', 'nom' => '', 'prenom' => '', 'role' => '', 'email' => ''];
        if ($action === 'edit') {
            $id = intval(isset($_GET['id']) ? $_GET['id'] : 0);
            if ($id) {
                $stmt = $pdo->prepare("SELECT * FROM personnel WHERE id = ?");
                $stmt->execute([$id]);
                $p = $stmt->fetch();
                if (!$p) {
                    echo "<div class='alert alert-danger'>Personnel non trouvé.</div>";
                    exit;
                }
            }
        }
        ?>
        <h2><?= $action === 'add' ? 'Ajouter un Personnel' : 'Modifier le Personnel' ?></h2>
        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>" />
            <input type="hidden" name="action" value="<?= $action === 'add' ? 'add' : 'edit' ?>" />
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $p['id'] ?>" />
            <?php endif; ?>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($p['nom']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($p['prenom']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Rôle</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="">Sélectionnez un rôle</option>
                    <option value="bibliothecaire" <?= $p['role'] === 'bibliothecaire' ? 'selected' : '' ?>>Bibliothécaire</option>
                    <option value="assistant" <?= $p['role'] === 'assistant' ? 'selected' : '' ?>>Assistant</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($p['email']) ?>" />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Laisser vide pour ne pas changer" />
            </div>
            <button type="submit" class="btn btn-primary"><?= $action === 'add' ? 'Ajouter' : 'Modifier' ?></button>
            <a href="personnel.php" class="btn btn-secondary ms-2">Annuler</a>
        </form>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
<script src="../assets/js/sidebar-toggle.js"></script>
</body>
</html>
