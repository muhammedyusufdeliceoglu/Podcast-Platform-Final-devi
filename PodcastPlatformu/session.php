<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['kullanici_id']);
}

function getCurrentUserId() {
    return $_SESSION['kullanici_id'] ?? null;
}

function getCurrentUserName() {
    return $_SESSION['kullanici_adi'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}
