<?php
/**
 * Tableau de bord administrateur
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/db.php';

requireAdminLogin();

// Statistiques simples
$stmt = $pdo->query("SELECT COUNT(*) as total_livres FROM livres");
$totalLivres = $stmt->fetch()['total_livres'];

$stmt = $pdo->query("SELECT COUNT(*) as total_membres FROM membres");
$totalMembres = $stmt->fetch()['total_membres'];

$stmt = $pdo->query("SELECT COUNT(*) as total_prets FROM prets WHERE date_retour_reelle IS NULL");
$totalPretsActifs = $stmt->fetch()['total_prets'];

$stmt = $pdo->query("SELECT COUNT(*) as total_personnel FROM personnel");
$totalPersonnel = $stmt->fetch()['total_personnel'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tableau de Bord - Bibliothèque</title>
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
        <h1>Bibliothèque - Tableau de bord</h1>
        <a href="../logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </header>
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card">
                    <h5>Livres</h5>
                    <p class="display-4"><?= $totalLivres ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <h5>Membres</h5>
                    <p class="display-4"><?= $totalMembres ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <h5>Prêts en cours</h5>
                    <p class="display-4"><?= $totalPretsActifs ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <h5>Personnel</h5>
                    <p class="display-4"><?= $totalPersonnel ?></p>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>
