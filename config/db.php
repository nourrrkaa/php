<?php
// ============================================================
// Database connection — PDO
// ============================================================

// Base URL for the project (no trailing slash)
// Change to '' if served from www root directly
define('BASE', '/php');

define('DB_HOST',    'localhost');
define('DB_NAME',    'yourose');
define('DB_USER',    'root');
define('DB_PASS',    '');          // WAMP default: empty password
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // In production, never display the raw error to users
    die(json_encode(['error' => 'Connexion à la base de données échouée.']));
}
