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
        $titre = sanitize($_POST['titre'] ?? '');
        $auteur_id = intval($_POST['auteur_id'] ?? 0);
        $categorie_id = intval($_POST['categorie_id'] ?? 0);
        $isbn = sanitize($_POST['isbn'] ?? '');
        $nombre_exemplaires = intval($_POST['nombre_exemplaires'] ?? 1);
        $image_couverture = sanitize($_POST['image_couverture'] ?? '');

        if ($action === 'add') {
            if (!$titre || !$auteur_id || !$categorie_id) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO livres (titre, auteur_id, categorie_id, isbn, nombre_exemplaires, image_couverture) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$titre, $auteur_id, $categorie_id, $isbn, $nombre_exemplaires, $image_couverture]);
                $success = "Livre ajouté avec succès.";
                $action = 'list';
            }
        } elseif ($action === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id || !$titre || !$auteur_id || !$categorie_id) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("UPDATE livres SET titre=?, auteur_id=?, categorie_id=?, isbn=?, nombre_exemplaires=?, image_couverture=? WHERE id=?");
                $stmt->execute([$titre, $auteur_id, $categorie_id, $isbn, $nombre_exemplaires, $image_couverture, $id]);
                $success = "Livre modifié avec succès.";
                $action = 'list';
            }
        }
    }
} elseif ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM livres WHERE id=?");
        $stmt->execute([$id]);
        $success = "Livre supprimé avec succès.";
        $action = 'list';
    }
}

// Récupération des données pour affichage
$stmt = $pdo->query("SELECT l.*, a.nom AS auteur_nom, a.prenom AS auteur_prenom, c.nom AS categorie_nom FROM livres l JOIN auteurs a ON l.auteur_id = a.id JOIN categories c ON l.categorie_id = c.id ORDER BY l.titre");
$livres = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM auteurs ORDER BY nom");
$auteurs = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
$categories = $stmt->fetchAll();

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion Livres - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <h1>Gestion des Livres</h1>
    <a href="../logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</header>
<div class="sidebar">
    <ul>
        <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li><a href="livres_modern.php" class="active"><i class="bi bi-book"></i> Livres</a></li>
        <li><a href="membres.php"><i class="bi bi-people"></i> Membres</a></li>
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
            <h2>Liste des Livres</h2>
            <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter un Livre</a>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>ISBN</th>
                    <th>Exemplaires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><?= htmlspecialchars($livre['titre']) ?></td>
                        <td><?= htmlspecialchars($livre['auteur_prenom'] . ' ' . $livre['auteur_nom']) ?></td>
                        <td><?= htmlspecialchars($livre['categorie_nom']) ?></td>
                        <td><?= htmlspecialchars($livre['isbn']) ?></td>
                        <td><?= htmlspecialchars($livre['nombre_exemplaires']) ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $livre['id'] ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $livre['id'] ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <?php
        $livre = ['id' => '', 'titre' => '', 'auteur_id' => '', 'categorie_id' => '', 'isbn' => '', 'nombre_exemplaires' => 1, 'image_couverture' => ''];
        if ($action === 'edit') {
            $id = intval($_GET['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
                $stmt->execute([$id]);
                $livre = $stmt->fetch();
                if (!$livre) {
                    echo "<div class='alert alert-danger'>Livre non trouvé.</div>";
                    exit;
                }
            }
        }
        ?>
        <h2><?= $action === 'add' ? 'Ajouter un Livre' : 'Modifier le Livre' ?></h2>
        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>" />
            <input type="hidden" name="action" value="<?= $action === 'add' ? 'add' : 'edit' ?>" />
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $livre['id'] ?>" />
            <?php endif; ?>
            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required />
            </div>
            <div class="mb-3">
                <label for="auteur_id" class="form-label">Auteur</label>
                <select class="form-select" id="auteur_id" name="auteur_id" required>
                    <option value="">Sélectionnez un auteur</option>
                    <?php foreach ($auteurs as $auteur): ?>
                        <option value="<?= $auteur['id'] ?>" <?= $auteur['id'] == $livre['auteur_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="categorie_id" class="form-label">Catégorie</label>
                <select class="form-select" id="categorie_id" name="categorie_id" required>
                    <option value="">Sélectionnez une catégorie</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $livre['categorie_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="isbn" name="isbn" value="<?= htmlspecialchars($livre['isbn']) ?>" />
            </div>
            <div class="mb-3">
                <label for="nombre_exemplaires" class="form-label">Nombre d'exemplaires</label>
                <input type="number" class="form-control" id="nombre_exemplaires" name="nombre_exemplaires" value="<?= htmlspecialchars($livre['nombre_exemplaires']) ?>" min="1" required />
            </div>
            <div class="mb-3">
                <label for="image_couverture" class="form-label">Image de couverture (URL)</label>
                <input type="url" class="form-control" id="image_couverture" name="image_couverture" value="<?= htmlspecialchars($livre['image_couverture']) ?>" />
            </div>
            <button type="submit" class="btn btn-primary"><?= $action === 'add' ? 'Ajouter' : 'Modifier' ?></button>
            <a href="livres_modern.php" class="btn btn-secondary ms-2">Annuler</a>
        </form>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
