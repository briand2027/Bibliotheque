<?php
/**
 * Fonctions utilitaires pour la plateforme
 * Validation, CSRF, messages, recherche, etc.
 */

/**
 * Nettoyer les entrées utilisateur pour éviter les injections XSS
 */
function sanitize($data) {
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Valider une adresse email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valider un numéro de téléphone (format simple)
 */
function isValidPhone($phone) {
    return preg_match('/^[0-9+\-\s()]+$/', $phone);
}

/**
 * Générer un token CSRF unique
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifier le token CSRF soumis
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Rediriger avec un message flash
 */
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header("Location: $url");
    exit;
}

/**
 * Afficher le message flash et le supprimer
 */
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}

/**
 * Fonction de recherche générique pour les livres
 */
function searchBooks($pdo, $query) {
    $stmt = $pdo->prepare("SELECT l.*, a.nom AS auteur_nom, a.prenom AS auteur_prenom, c.nom AS categorie_nom
                           FROM livres l
                           JOIN auteurs a ON l.auteur_id = a.id
                           JOIN categories c ON l.categorie_id = c.id
                           WHERE l.titre LIKE ? OR CONCAT(a.prenom, ' ', a.nom) LIKE ? OR c.nom LIKE ?");
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

/**
 * Fonction de recherche pour les membres
 */
function searchMembers($pdo, $query) {
    $stmt = $pdo->prepare("SELECT * FROM membres WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?");
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

/**
 * Calculer les pénalités pour un prêt (exemple simple : 0.50€ par jour de retard)
 */
function calculatePenalties($dateRetourPrevue, $dateRetourReelle = null) {
    $dateRetour = $dateRetourReelle ?: date('Y-m-d');
    $diff = strtotime($dateRetour) - strtotime($dateRetourPrevue);
    $daysLate = floor($diff / (60 * 60 * 24));
    return max(0, $daysLate * 0.50); // 0.50€ par jour
}

/**
 * Formater une date en français
 */
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}
?>
