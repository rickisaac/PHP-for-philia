<?php
session_start();

// Basic configuration
define('APP_URL', 'http://localhost:8000');
define('APP_NAME', 'PHILIA EVENTS');
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');

// Include database
$pdo = require_once __DIR__ . '/database.php';

// Helper for absolute URL
function url($path = '') {
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

// Basic security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
