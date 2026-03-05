<?php
// Core Configuration & Database Connection
session_start();

$host = 'localhost';
$db_name = 'saiwak_portfolio';
$username = 'root'; 
$password = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Global Site Constants
define('SITE_NAME', 'Saiwak Ram Portfolio');
define('DEVELOPER_NAME', 'Saiwak Ram');
define('DEVELOPER_EMAIL', 'saiwak786pur@gmail.com');
define('DEVELOPER_LOCATION', 'Rahim Yar Khan, Punjab Pakistan');

// Utility Functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['admin_user']);
}
?>
