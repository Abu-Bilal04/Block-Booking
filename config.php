<?php
session_start();

// Database settings - change these to your local settings
$DB_HOST = '127.0.0.1';
$DB_NAME = 'dysa_block_db';
$DB_USER = 'root';
$DB_PASS = '';

// PDO connection
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper: is logged in
function is_customer_logged_in() {
    return isset($_SESSION['customer_id']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}
