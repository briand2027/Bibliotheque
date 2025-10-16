<?php
require_once '../includes/auth_member.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireMemberLogin();

$member = getCurrentMember();

// Récupération des prêts du membre
$stmt = $pdo->prepare("
    SELECT p.*, l.titre, CONCAT(a.prenom, ' ', a.nom) AS auteur, p.date_emprunt, p.date_retour_prevue, p.date_retour_reelle
    FROM prets p
    JOIN livres l ON p.livre_id = l.id
    JOIN auteurs a ON l.auteur_id = a.id
    WHERE p.membre_id = ?
    ORDER BY p.date_emprunt DESC
");
$stmt->execute([$member['id']]);
$prets = $stmt->fetchAll();

// Statistiques
$total_prets = count($prets);
$prets_en_cours = count(array_filter($prets, function($p) { return $p['date_retour_reelle'] === null; }));
$prets_retournes = $total_prets - $prets_en_cours;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tableau de bord Membre - Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<header>
    <h1>Tableau de bord Membre</h1>
    <div class="d-flex align-items-center">
        <span class="me-3">Bienvenue, <?= htmlspecialchars($member['prenom'] . ' ' . $member['nom']) ?></span>
        <a href="../logout_member.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
</header>
<main class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total des prêts</h5>
                    <p class="card-text display-4 text-primary"><?= $total_prets ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Prêts en cours</h5>
                    <p class="card-text display-4 text-warning"><?= $prets_en_cours ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Prêts retournés</h5>
                    <p class="card-text display-4 text-success"><?= $prets_retournes ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Mes Prêts</h5>
        </div>
        <div class="card-body">
            <?php if ($prets): ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Date d'emprunt</th>
                            <th>Date retour prévue</th>
                            <th>Date retour réelle</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prets as $pret): ?>
                            <tr>
                                <td><?= htmlspecialchars($pret['titre']) ?></td>
                                <td><?= htmlspecialchars($pret['auteur']) ?></td>
                                <td><?= htmlspecialchars($pret['date_emprunt']) ?></td>
                                <td><?= htmlspecialchars($pret['date_retour_prevue']) ?></td>
                                <td><?= $pret['date_retour_reelle'] ? htmlspecialchars($pret['date_retour_reelle']) : '-' ?></td>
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
