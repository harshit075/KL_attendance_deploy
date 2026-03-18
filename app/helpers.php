<?php

/**
 * Global helper functions
 */

// Generate a CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Check CSRF token
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die("CSRF Token Verification Failed.");
    }
    return true;
}

// Sanitize user output for views (XSS prevention)
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Return old form values
function old($key, $default = '') {
    return isset($_SESSION['old'][$key]) ? escape($_SESSION['old'][$key]) : $default;
}

// Clear old form values (call at end of views)
function clear_old() {
    unset($_SESSION['old']);
}

// Flash messages
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Get Dynamic Base URL
function base_url($path = '') {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];

    // Determine if we are running via the bridge (root index.php) or directly from public/
    // When running via bridge, SCRIPT_FILENAME ends in /index.php at root
    // When running locally via public/, SCRIPT_NAME is /public/index.php or similar
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    
    // If the script is public/index.php, base is one level up from /public
    if (str_ends_with($scriptName, '/public/index.php')) {
        $baseFolder = rtrim(str_replace('/public/index.php', '', $scriptName), '/');
    } else {
        // Running via root bridge index.php
        $baseFolder = rtrim(dirname($scriptName), '/\\');
        if ($baseFolder === '/' || $baseFolder === '\\') $baseFolder = '';
    }

    $url = $protocol . "://" . $host . $baseFolder . '/' . ltrim($path, '/');
    
    // Local fix: If we are running via bridge and requesting assets, but assets are in public/
    // and the server doesn't follow .htaccess (like php -S), we need to check if the file exists in public/
    if (str_starts_with(ltrim($path, '/'), 'assets/') && !str_contains($url, '/public/assets/')) {
        // Only do this if we are running in a local environment (localhost)
        if (str_contains($host, 'localhost') || str_contains($host, '127.0.0.1')) {
            $url = $protocol . "://" . $host . $baseFolder . '/public/' . ltrim($path, '/');
        }
    }

    return $url;
}

// Format decimal hours to Xh Ym
function format_hours($decimal_hours) {
    if ($decimal_hours === null || $decimal_hours === '') return '-';
    if (!is_numeric($decimal_hours)) return escape($decimal_hours); // In case it's a string like 'N/A'
    
    $hours = floor(abs($decimal_hours));
    $minutes = round((abs($decimal_hours) - $hours) * 60);
    
    // Handle case where rounding makes minutes 60
    if ($minutes == 60) {
        $hours += 1;
        $minutes = 0;
    }
    
    $sign = ($decimal_hours < 0) ? '-' : '';
    
    if ($minutes > 0) {
        return sprintf("%s%dh %02dm", $sign, $hours, $minutes);
    } else {
        return sprintf("%s%dh", $sign, $hours);
    }
}
