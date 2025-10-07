<?php
// auth_guard.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function require_login() {
    if (!isset($_SESSION['user'])) {
        header('Location: /login.php?msg=Please+login');
        exit;
    }
}

function require_role($roles = []) {
    require_login();
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, $roles)) {
        header('Location: /index.php?msg=Access+denied');
        exit;
    }
}
?>