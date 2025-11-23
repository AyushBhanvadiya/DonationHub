<?php
require_once __DIR__ . '/config.php';

// Create connection to MySQL server first (without selecting DB)
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($mysqli->connect_errno) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

// Ensure database exists
$dbName = DB_NAME;
if (!$mysqli->select_db($dbName)) {
    $mysqli->query("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    if (!$mysqli->select_db($dbName)) {
        die('Failed to select or create database: ' . $mysqli->error);
    }
}

$mysqli->set_charset('utf8mb4');

// ✅ Prevent redeclaration of esc()
if (!function_exists('esc')) {
    function esc($str) {
        global $mysqli;
        return $mysqli->real_escape_string($str);
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lightweight migrations to keep schema up-to-date
@$mysqli->query("ALTER TABLE messages ADD COLUMN IF NOT EXISTS is_read TINYINT(1) NOT NULL DEFAULT 0");
@$mysqli->query("ALTER TABLE donations ADD COLUMN IF NOT EXISTS other_name VARCHAR(255) NULL");
@$mysqli->query("ALTER TABLE donations ADD COLUMN IF NOT EXISTS other_description TEXT NULL");
@$mysqli->query("CREATE TABLE IF NOT EXISTS user_otps (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL, otp VARCHAR(6) NOT NULL, expires_at TIMESTAMP NOT NULL, verified TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_email (email), INDEX idx_otp (otp))");
@$mysqli->query("ALTER TABLE users ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) DEFAULT 0");
?>
