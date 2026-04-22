<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sonnenhof_cms');

// Site Settings
define('SITE_URL', 'http://localhost/website/public_html');
define('SITE_NAME', 'Sonnenhof Reittherapie');

// Admin Settings
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // Change this!
define('SESSION_TIMEOUT', 3600); // 1 hour

// Database Connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
} catch (PDOException $e) {
    die("Connection Error: " . $e->getMessage());
}

// Helper Functions
function jsonResponse($data, $statusCode = 200) {
    header('Content-Type: application/json');
    header("HTTP/1.1 $statusCode");
    echo json_encode($data);
    exit;
}

function getParam($name, $default = null) {
    return $_POST[$name] ?? $_GET[$name] ?? $default;
}

function sanitize($input) {
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: ../admin/login.php");
        exit;
    }
}
?>
