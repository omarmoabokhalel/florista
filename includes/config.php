<?php
// =============================================
// FLORISTA - Database Configuration
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'florista_db');
define('SITE_URL', 'http://localhost/florista');
define('SITE_NAME', 'Florista');

// Create connection
function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('<div style="font-family:sans-serif;padding:30px;background:#1a0a0a;color:#ff6b6b;min-height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;">
            <h2>⚠️ Database Connection Failed</h2>
            <p>Please make sure XAMPP MySQL is running and database is imported.</p>
            <code>' . $conn->connect_error . '</code>
        </div>');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Helper: Redirect
function redirect($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit();
}

// Helper: Format price
function formatPrice($price) {
    return number_format($price, 2) . ' EGP';
}

// Cart helpers
function getCart() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function getCartCount() {
    $cart = getCart();
    return array_sum(array_column($cart, 'quantity'));
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}
?>