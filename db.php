<?php
// db.php - database connection
// Using XAMPP / default local MySQL settings. Change if your MySQL credentials differ.
$DB_HOST = 'localhost';
$DB_NAME = 'login_register_db';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default: empty password

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Do not expose details in production. For local dev, this helps debug.
    http_response_code(500);
    echo "Database connection failed: " . htmlspecialchars($e->getMessage());
    exit;
}

?>
