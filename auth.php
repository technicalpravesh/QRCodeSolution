<?php
// Start session only if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: /login.php");
        exit;
    }
}

function current_user() {
    global $pdo;
    if (!is_logged_in()) return null;

    $ps = $pdo->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
    $ps->execute([$_SESSION['user_id']]);
    return $ps->fetch(PDO::FETCH_ASSOC);
}

function is_admin() {
    $u = current_user();
    return $u && ($u['role'] ?? '') === 'admin';
}
