<?php
// ══════════════════════════════════════════
//  Digitract — Database Configuration
//  Edit these values to match your server
// ══════════════════════════════════════════

define('DB_HOST',   'localhost');
define('DB_NAME',   'digitract');
define('DB_USER',   'root');
define('DB_PASS',   '');
define('DB_CHARSET','utf8mb4');

function getDB(): PDO {
    static $_pdo = null;
    if ($_pdo === null) {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $_pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $_pdo;
}

// Expose as global $pdo for all files that use it directly
$pdo = getDB();
