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
        $membre_id = intval($_POST['membre_id'] ?? 0);
        $livre_id = intval($_POST['livre_id'] ?? 0);
        $personnel_id = intval($_POST['personnel_id'] ?? 0);
        $date_emprunt = sanitize($_POST['date_emprunt'] ?? '');
        $date_retour_prevue = sanitize($_POST['date_retour_prevue'] ?? '');
        $date_retour_reelle = sanitize($_POST['date_retour_reelle'] ?? '');

        if ($action === 'add') {
            if (!$membre_id || !$livre_id || !$personnel_id || !$date_emprunt || !$date_retour_prevue) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO prets (membre_id, livre_id, personnel_id, date_emprunt, date_retour_prevue, date_retour_reelle) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$membre_id, $livre_id, $personnel_id, $date_emprunt, $date_retour_prevue, $date_retour_reelle ?: null]);
                $success = "Prêt ajouté avec succès.";
                $action = 'list';
            }
        } elseif ($action === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id || !$membre_id || !$livre_id || !$personnel_id || !$date_emprunt || !$date_retour_prevue) {
                $errors[] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $stmt = $pdo->prepare("UPDATE prets SET membre_id=?, livre_id=?, personnel_id=?, date_emprunt=?, date_retour_prevue=?, date_retour_reelle=? WHERE id=?");
                $stmt->execute([$membre_id, $livre_id, $personnel_id, $date_emprunt, $date_retour_prevue, $date_retour_reelle ?: null, $id]);
                $success = "Prêt modifié avec succès.";
                $action = 'list';
            }
        }
    }
} elseif ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM prets WHERE id=?");
        $stmt->execute([$id]);
        $success = "Prêt supprimé avec succès.";
        $action = 'list';
    }
}

// Récupération des données pour affichage
$stmt = $pdo->query("SELECT p.*, m.nom AS membre_nom, m.prenom AS membre_prenom, l.titre AS livre_titre FROM prets p JOIN membres m ON p.membre_id = m.id JOIN livres l ON p.livre_id = l.id ORDER BY p.date_emprunt DESC");
$prets = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM membres ORDER BY nom, prenom");
$membres = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM livres ORDER BY titre");
$livres = $stmt->fetchAll();

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion Prêts - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <button id="sidebarToggleBtn" class="sidebar-toggle-btn" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>
    <h1>Gestion des Prêts</h1>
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
            <h2>Liste des Prêts</h2>
            <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter un Prêt</a>
        </div>
        <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Membre</th>
                    <th>Livre</th>
                    <th>Date Prêt</th>
                    <th>Date Retour Prévue</th>
                    <th>Date Retour Réelle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prets as $pret): ?>
                    <tr>
                        <td><?= htmlspecialchars($pret['membre_prenom'] . ' ' . $pret['membre_nom']) ?></td>
                        <td><?= htmlspecialchars($pret['livre_titre']) ?></td>
                        <td><?= htmlspecialchars($pret['date_emprunt']) ?></td>
                        <td><?= htmlspecialchars($pret['date_retour_prevue']) ?></td>
                        <td><?= htmlspecialchars($pret['date_retour_reelle'] ?? '') ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $pret['id'] ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $pret['id'] ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <?php
        $pret = ['id' => '', 'membre_id' => '', 'livre_id' => '', 'date_emprunt' => '', 'date_retour_prevue' => '', 'date_retour_reelle' => ''];
        if ($action === 'edit') {
            $id = intval($_GET['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("SELECT * FROM prets WHERE id = ?");
                $stmt->execute([$id]);
                $pret = $stmt->fetch();
                if (!$pret) {
                    echo "<div class='alert alert-danger'>Prêt non trouvé.</div>";
                    exit;
                }
            }
        }
        ?>
        <h2><?= $action === 'add' ? 'Ajouter un Prêt' : 'Modifier le Prêt' ?></h2>
        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>" />
            <input type="hidden" name="action" value="<?= $action === 'add' ? 'add' : 'edit' ?>" />
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $pret['id'] ?>" />
            <?php endif; ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="membre_id" class="form-label">Membre</label>
                    <select class="form-select" id="membre_id" name="membre_id" required>
                        <option value="">Sélectionnez un membre</option>
                        <?php foreach ($membres as $membre): ?>
                            <option value="<?= $membre['id'] ?>" <?= $membre['id'] == $pret['membre_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="livre_id" class="form-label">Livre</label>
                    <select class="form-select" id="livre_id" name="livre_id" required>
                        <option value="">Sélectionnez un livre</option>
                        <?php foreach ($livres as $livre): ?>
                            <option value="<?= $livre['id'] ?>" <?= $livre['id'] == $pret['livre_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($livre['titre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="personnel_id" class="form-label">Personnel</label>
                    <select class="form-select" id="personnel_id" name="personnel_id" required>
                        <option value="">Sélectionnez un personnel</option>
                        <?php foreach ($personnels as $personnel): ?>
                            <option value="<?= $personnel['id'] ?>" <?= $personnel['id'] == $pret['personnel_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($personnel['prenom'] . ' ' . $personnel['nom'] . ' (' . $personnel['role'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_emprunt" class="form-label">Date de Prêt</label>
                    <input type="date" class="form-control" id="date_emprunt" name="date_emprunt" value="<?= htmlspecialchars($pret['date_emprunt']) ?>" required />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_retour_prevue" class="form-label">Date de Retour Prévue</label>
                    <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" value="<?= htmlspecialchars($pret['date_retour_prevue']) ?>" required />
                </div>
            </div>
            <div class="mb-3">
                <label for="date_retour_reelle" class="form-label">Date de Retour Réelle</label>
                <input type="date" class="form-control" id="date_retour_reelle" name="date_retour_reelle" value="<?= htmlspecialchars($pret['date_retour_reelle']) ?>" />
            </div>
            <button type="submit" class="btn btn-primary"><?= $action === 'add' ? 'Ajouter' : 'Modifier' ?></button>
            <a href="prets.php" class="btn btn-secondary ms-2">Annuler</a>
        </form>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
