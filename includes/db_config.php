<?php
// includes/db_config.php
$host = 'localhost';
$dbname = 'uniparcel_db';          // Make sure this matches your actual database name
$username = 'root';                // Default XAMPP username
$password = '';                    // Default XAMPP password (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Optional: set character encoding
    $pdo->exec("SET NAMES utf8");
} catch (PDOException $e) {
    // In production, hide this message - for development, show it
    die("Database connection failed: " . $e->getMessage());
}
?>