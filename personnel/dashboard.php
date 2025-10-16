<?php
require_once '../includes/auth_personnel.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requirePersonnelLogin();

$personnel = getCurrentPersonnel();

// Statistiques générales
$stmt = $pdo->query("SELECT COUNT(*) as total_livres FROM livres");
$total_livres = $stmt->fetch()['total_livres'];

$stmt = $pdo->query("SELECT COUNT(*) as total_membres FROM membres");
$total_membres = $stmt->fetch()['total_membres'];

$stmt = $pdo->query("SELECT COUNT(*) as total_personnel FROM personnel");
$total_personnel = $stmt->fetch()['total_personnel'];

$stmt = $pdo->query("SELECT COUNT(*) as prets_en_cours FROM prets WHERE date_retour_reelle IS NULL");
$prets_en_cours = $stmt->fetch()['prets_en_cours'];

// Récupération des derniers prêts
$stmt = $pdo->query("
    SELECT p.*, l.titre, m.nom as membre_nom, m.prenom as membre_prenom
    FROM prets p
    JOIN livres l ON p.livre_id = l.id
    JOIN membres m ON p.membre_id = m.id
    ORDER BY p.date_emprunt DESC
    LIMIT 10
");
$derniers_prets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tableau de bord Personnel - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <h1>Tableau de bord Personnel</h1>
    <div class="d-flex align-items-center">
        <span class="me-3">Bienvenue, <?= htmlspecialchars($personnel['prenom'] . ' ' . $personnel['nom']) ?> (<?= htmlspecialchars($personnel['role']) ?>)</span>
        <a href="../logout_personnel.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
</header>
<main class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Livres</h5>
                    <p class="card-text display-4 text-primary"><?= $total_livres ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Membres</h5>
                    <p class="card-text display-4 text-success"><?= $total_membres ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Personnel</h5>
                    <p class="card-text display-4 text-info"><?= $total_personnel ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Prêts en cours</h5>
                    <p class="card-text display-4 text-warning"><?= $prets_en_cours ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Derniers Prêts</h5>
        </div>
        <div class="card-body">
            <?php if ($derniers_prets): ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Membre</th>
                            <th>Date d'emprunt</th>
                            <th>Date retour prévue</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($derniers_prets as $pret): ?>
                            <tr>
                                <td><?= htmlspecialchars($pret['titre']) ?></td>
                                <td><?= htmlspecialchars($pret['membre_prenom'] . ' ' . $pret['membre_nom']) ?></td>
                                <td><?= htmlspecialchars($pret['date_emprunt']) ?></td>
                                <td><?= htmlspecialchars($pret['date_retour_prevue']) ?></td>
                                <td>
                                    <?php if ($pret['date_retour_reelle']): ?>
                                        <span class="badge bg-success">Retourné</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">En cours</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">Aucun prêt trouvé.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
