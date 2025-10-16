<?php
// Sidebar menu include for admin pages
?>
<div class="sidebar" id="sidebar">
    <ul>
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li><a href="auteurs.php" class="<?= basename($_SERVER['PHP_SELF']) === 'auteurs.php' ? 'active' : '' ?>"><i class="bi bi-person-lines-fill"></i> Auteurs</a></li>
        <li><a href="livres.php" class="<?= basename($_SERVER['PHP_SELF']) === 'livres.php' ? 'active' : '' ?>"><i class="bi bi-book"></i> Livres</a></li>
        <li><a href="membres.php" class="<?= basename($_SERVER['PHP_SELF']) === 'membres.php' ? 'active' : '' ?>"><i class="bi bi-people"></i> Membres</a></li>
        <li><a href="personnel.php" class="<?= basename($_SERVER['PHP_SELF']) === 'personnel.php' ? 'active' : '' ?>"><i class="bi bi-person-badge"></i> Personnel</a></li>
        <li><a href="prets.php" class="<?= basename($_SERVER['PHP_SELF']) === 'prets.php' ? 'active' : '' ?>"><i class="bi bi-journal-check"></i> Prêts</a></li>
        <li><a href="categories.php" class="<?= basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : '' ?>"><i class="bi bi-tags"></i> Catégories</a></li>
    </ul>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
