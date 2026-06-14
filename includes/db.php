<?php
define('DB_HOST', 'sql208.infinityfree.com');
define('DB_USER', 'if0_42183219');
define('DB_PASS', 'JvV4tjQENl');
define('DB_NAME', 'if0_42183219_faith_fashion_db');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(json_encode(['error' => 'Connexion impossible à la base de données.']));
}
