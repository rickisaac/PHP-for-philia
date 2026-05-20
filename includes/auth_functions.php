<?php
require_once __DIR__ . '/../config/config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . url('/login.php'));
        die();
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . url('/login.php'));
        die();
    }
}

function loginUser($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['email'] = $user['email'];
}

function logoutUser() {
    session_unset();
    session_destroy();
}
