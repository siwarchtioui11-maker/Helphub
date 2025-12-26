<?php
require_once 'config.php';

function validatePassword($password) {
    return preg_match('/^[A-Za-z0-9]{7,}[#$]$/', $password);
}

function validatePseudo($pseudo) {
    return preg_match('/^[A-Za-z]+$/', $pseudo);
}

function validateCIN($cin) {
    return preg_match('/^\d{8}$/', $cin);
}

function validateMatriculeFiscal($matricule) {
    return preg_match('/^\$[A-Z]{3}\d{2}$/', $matricule);
}

function isLoggedIn() {
    return isset($_SESSION['user_type']) && isset($_SESSION['user_id']);
}

function isAssociation() {
    return isLoggedIn() && $_SESSION['user_type'] === 'association';
}

function isDonateur() {
    return isLoggedIn() && $_SESSION['user_type'] === 'donateur';
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function redirectIfNotAssociation(): void {
    redirectIfNotLoggedIn();
    if (!isAssociation()) {
        header("Location: index.php");
        exit();
    }
}

function redirectIfNotDonateur() {
    redirectIfNotLoggedIn();
    if (!isDonateur()) {
        header("Location: index.php");
        exit();
    }
}
?>