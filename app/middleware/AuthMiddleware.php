<?php

class AuthMiddleware {
    
    public static function check() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . base_url('login'));
            exit();
        }
    }

    public static function isAdmin() {
        self::check();
        if ($_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            die("403 Forbidden - Admin access required.");
        }
    }

    public static function isEmployee() {
        self::check();
        if ($_SESSION['user_role'] !== 'employee') {
            http_response_code(403);
            die("403 Forbidden - Employee access required.");
        }
    }
}
