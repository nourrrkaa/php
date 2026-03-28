<?php
// ============================================================
// Auth helpers — session management
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Returns true if a user is logged in */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/** Returns true if the logged-in user is admin */
function isAdmin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/** Redirect to login if not logged in */
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE . '/pages/connexion.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/** Redirect to homepage if not admin */
function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE . '/index.php');
        exit;
    }
}

/** Safely echo a value (XSS prevention) */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
