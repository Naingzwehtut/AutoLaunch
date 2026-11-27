<?php
// Opens the database connection as $conn.
// The credentials live in config.local.php at the project root, which is not committed.
// Copy config.example.php to config.local.php and fill in your own values.

$configFile = __DIR__ . '/../config.local.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    die('Missing config.local.php. Copy config.example.php to config.local.php and set your database details.');
}
$dbConfig = require $configFile;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(
        $dbConfig['host'],
        $dbConfig['username'],
        $dbConfig['password'],
        $dbConfig['database']
    );
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Database connection failed.');
}
