<?php
/**
 * Database Connection using PDO
 */

$db_host = 'localhost';
$db_name = 'ecommerce_db';
$db_user = 'root';
$db_pass = ''; // XAMPP default

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass);

    // PDO settings
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    if (ENV === 'local') {
        die("Database connection failed: " . $e->getMessage());
    } else {
        die("Database connection error. Please try later.");
    }
}
