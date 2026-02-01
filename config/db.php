<?php
// config/db.php

// Database Credentials
// $host = 'localhost';
// $dbname = 'restaurant_db';
// $username = 'root';
// $password = '';     // Check your XAMPP password (often empty or 'root')

$host = 'localhost';
$dbname = 'np03cs4a240065';
$username = 'np03cs4a240065';
$password = 'EWjMYaM49T'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Auto-detect Base URL
$base_url = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base_url = preg_replace('#/public.*$#', '', $base_url);
$base_url = rtrim($base_url, '/');

if (!defined('BASE_URL'))
    define('BASE_URL', $base_url);