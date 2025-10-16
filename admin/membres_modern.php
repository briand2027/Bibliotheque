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
        $email = sanitize($_POST['email'] ?? '');
        $telephone = sanitize($_POST['telephone'] ?? '');

        if ($action === 'add') {
            if (!$nom || !$prenom || !$email) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO membres (nom, prenom, email, telephone) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nom, $prenom, $email, $telephone]);
                $success = "Membre ajouté avec succès.";
                $action = 'list';
            }
        } elseif ($action === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id || !$nom || !$prenom || !$email) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("UPDATE membres SET nom=?, prenom=?, email=?, telephone=? WHERE id=?");
                $stmt->execute([$nom, $prenom, $email, $telephone, $id]);
                $success = "Membre modifié avec succès.";
                $action = 'list';
            }
        }
    }
} elseif ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM membres WHERE id=?");
        $stmt->execute([$id]);
        $success = "Membre supprimé avec succès.";
        $action = 'list';
    }
}

// Récupération des membres
$stmt = $pdo->query("SELECT * FROM membres ORDER BY nom, prenom");
$membres = $stmt->fetchAll();

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion Membres - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <h1>Gestion des Membres</h1>
    <a href="../logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</header>
<div class="sidebar">
    <ul>
        <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li><a href="livres.php"><i class="bi bi-book"></i> Livres</a></li>
        <li><a href="membres_modern.php" class="active"><i class="bi bi-people"></i> Membres</a></li>
        <li><a href="personnel.php"><i class="bi bi-person-badge"></i> Personnel</a></li>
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
            <h2>Liste des Membres</h2>
            <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter un Membre</a>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($membres as $membre): ?>
                    <tr>
                        <td><?= htmlspecialchars($membre['nom']) ?></td>
                        <td><?= htmlspecialchars($membre['prenom']) ?></td>
                        <td><?= htmlspecialchars($membre['email']) ?></td>
                        <td><?= htmlspecialchars($membre['telephone']) ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $membre['id'] ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $membre['id'] ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <?php
        $membre = ['id' => '', 'nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
        if ($action === 'edit') {
            $id = intval($_GET['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("SELECT * FROM membres WHERE id = ?");
                $stmt->execute([$id]);
                $membre = $stmt->fetch();
                if (!$membre) {
                    echo "<div class='alert alert-danger'>Membre non trouvé.</div>";
                    exit;
                }
            }
        }
        ?>
        <h2><?= $action === 'add' ? 'Ajouter un Membre' : 'Modifier le Membre' ?></h2>
        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>" />
            <input type="hidden" name="action" value="<?= $action === 'add' ? 'add' : 'edit' ?>" />
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $membre['id'] ?>" />
            <?php endif; ?>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($membre['nom']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($membre['prenom']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($membre['email']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="telephone" name="telephone" value="<?= htmlspecialchars($membre['telephone']) ?>" />
            </div>
            <button type="submit" class="btn btn-primary"><?= $action === 'add' ? 'Ajouter' : 'Modifier' ?></button>
            <a href="membres_modern.php" class="btn btn-secondary ms-2">Annuler</a>
        </form>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
