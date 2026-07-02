<?php
// AI-Solutions Website Configuration
// Update these settings according to your XAMPP environment

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_solutions');
define('DB_USER', 'root'); // Default XAMPP username
define('DB_PASS', '');     // Default XAMPP password (empty)

// Site Configuration
define('SITE_NAME', 'AI-Solutions');
define('SITE_TAGLINE', 'Innovative Software Solutions for Your Business');
define('SITE_URL', 'http://localhost/php-website'); // Update this to your local URL

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/New_York');

// Database Connection
function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Database Connection Failed: " . $e->getMessage());
    }
}

// Helper Functions
function sanitize($data) {
    return stripslashes(trim((string) $data));
}

function sanitizeHtmlContent($html) {
    $html = trim((string) $html);
    return strip_tags($html, '<p><br><ul><ol><li><strong><b><em><i><blockquote><code><pre><h2><h3><h4><h5><h6>');
}

function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

function formatDateShort($date) {
    return date('M j, Y', strtotime($date));
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

function verifyCsrfToken($token) {
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function getSettings() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
    $settings = $stmt->fetch();

    if ($settings) {
        return $settings;
    }

    return [
        'id' => null,
        'site_name' => SITE_NAME,
        'tagline' => SITE_TAGLINE,
        'contact_email' => null,
        'contact_phone' => null,
        'address' => null,
        'logo_url' => null,
        'updated_at' => null
    ];
}
?>
