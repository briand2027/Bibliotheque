<?php
session_start();

function requireMemberLogin() {
    if (!isset($_SESSION['member_id'])) {
        header('Location: ../login_member.php');
        exit;
    }
}

function memberLogin($username, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT id, nom, prenom, mot_de_passe FROM membres WHERE username = ?");
    $stmt->execute([$username]);
    $member = $stmt->fetch();

    if ($member && password_verify($password, $member['mot_de_passe'])) {
        $_SESSION['member_id'] = $member['id'];
        $_SESSION['member_nom'] = $member['nom'];
        $_SESSION['member_prenom'] = $member['prenom'];
        return true;
    }
    return false;
}

function memberLogout() {
    session_unset();
    session_destroy();
    header('Location: login_member.php');
    exit;
}

function getCurrentMember() {
    if (isset($_SESSION['member_id'])) {
        return [
            'id' => $_SESSION['member_id'],
            'nom' => $_SESSION['member_nom'],
            'prenom' => $_SESSION['member_prenom']
        ];
    }
    return null;
}
?>
