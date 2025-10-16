<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$errors = [];
$success = '';
$action = $_GET['action'] ?? 'list';

// Traitement des actions CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Token CSRF invalide.";
    } else {
        $nom = sanitize($_POST['nom'] ?? '');
        $prenom = sanitize($_POST['prenom'] ?? '');
        $poste = sanitize($_POST['poste'] ?? '');
        $email = sanitize($_POST['email'] ?? '');

        if ($action === 'add') {
            if (!$nom || !$prenom || !$poste) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO personnel (nom, prenom, poste, email) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nom, $prenom, $poste, $email]);
                $success = "Personnel ajouté avec succès.";
                $action = 'list';
            }
        } elseif ($action === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id || !$nom || !$prenom || !$poste) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("UPDATE personnel SET nom=?, prenom=?, poste=?, email=? WHERE id=?");
                $stmt->execute([$nom, $prenom, $poste, $email, $id]);
                $success = "Personnel modifié avec succès.";
                $action = 'list';
            }
        }
    }
} elseif ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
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
    <h1>Gestion du Personnel</h1>
    <a href="../logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</header>
<div class="sidebar">
    <ul>
        <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li><a href="livres.php"><i class="bi bi-book"></i> Livres</a></li>
        <li><a href="membres.php"><i class="bi bi-people"></i> Membres</a></li>
        <li><a href="personnel_modern.php" class="active"><i class="bi bi-person-badge"></i> Personnel</a></li>
        <li><a href="prets.php"><i class="bi bi-journal-check"></i> Prêts</a></li>
    </ul>
</div>
<main class="main-content container">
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
                    <th>Poste</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnel as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= htmlspecialchars($p['prenom']) ?></td>
                        <td><?= htmlspecialchars($p['poste']) ?></td>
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
        $p = ['id' => '', 'nom' => '', 'prenom' => '', 'poste' => '', 'email' => ''];
        if ($action === 'edit') {
            $id = intval($_GET['id'] ?? 0);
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
                <label for="poste" class="form-label">Poste</label>
                <input type="text" class="form-control" id="poste" name="poste" value="<?= htmlspecialchars($p['poste']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($p['email']) ?>" />
            </div>
            <button type="submit" class="btn btn-primary"><?= $action === 'add' ? 'Ajouter' : 'Modifier' ?></button>
            <a href="personnel_modern.php" class="btn btn-secondary ms-2">Annuler</a>
        </form>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
