<?php
session_start();

function requirePersonnelLogin() {
    if (!isset($_SESSION['personnel_id'])) {
        header('Location: ../login_personnel.php');
        exit;
    }
}

function personnelLogin($email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT id, nom, prenom, role, mot_de_passe FROM personnel WHERE email = ?");
    $stmt->execute([$email]);
    $personnel = $stmt->fetch();

    if ($personnel && password_verify($password, $personnel['mot_de_passe'])) {
        $_SESSION['personnel_id'] = $personnel['id'];
        $_SESSION['personnel_nom'] = $personnel['nom'];
        $_SESSION['personnel_prenom'] = $personnel['prenom'];
        $_SESSION['personnel_role'] = $personnel['role'];
        return true;
    }
    return false;
}

function personnelLogout() {
    session_unset();
    session_destroy();
    header('Location: login_personnel.php');
    exit;
}

function getCurrentPersonnel() {
    if (isset($_SESSION['personnel_id'])) {
        return [
            'id' => $_SESSION['personnel_id'],
            'nom' => $_SESSION['personnel_nom'],
            'prenom' => $_SESSION['personnel_prenom'],
            'role' => $_SESSION['personnel_role']
        ];
    }
    return null;
}
?>
