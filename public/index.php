<?php

require_once __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Kolkata'); // Ensure exact local timezone for India
// Configure Session to be persistent (30 days) instead of expiring on browser close
session_set_cookie_params([
    'lifetime' => 86400 * 1, //1 day
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

// Simple Autoloader
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/middleware/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load Helpers
require_once __DIR__ . '/../app/helpers.php';

// Initialize Router
require_once __DIR__ . '/../routes/web.php';
