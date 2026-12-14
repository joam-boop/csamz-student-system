<?php
// Update these settings if your local MySQL configuration is different.
$host = 'localhost';
$dbname = 'csamz_tss_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Do not expose database credentials or internal error details to visitors.
    http_response_code(500);
    exit('Database connection failed. Check that MySQL is running and db.php settings are correct.');
}
