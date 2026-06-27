<?php
/**
 * ZENTRO RESORT — Master Config
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

define('APP_NAME',            'ZENTRO RESORT');
define('APP_TAGLINE',         'A Sanctuary of Modern Luxury');
define('APP_URL',             'http://localhost/zentro-resort');
define('APP_EMAIL',           'reservations@zentroresort.com');
define('APP_PHONE',           '+91 98765 43210');
define('APP_WHATSAPP',        '919876543210');
define('APP_CURRENCY',        'INR');
define('APP_CURRENCY_SYMBOL', '₹');
define('TAX_PERCENT',         12);

// Database
define('DB_HOST',    'localhost');
define('DB_NAME',    'zentro_resort');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// Razorpay
define('RAZORPAY_KEY_ID',     getenv('RAZORPAY_KEY_ID')     ?: 'rzp_test_REPLACE_ME');
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: 'REPLACE_ME');

// Security
define('CSRF_KEY',        'zentro_csrf');
define('PASSWORD_PEPPER', 'zEntR0$#PepPer!2026');

// Uploads
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', APP_URL . '/uploads/');
