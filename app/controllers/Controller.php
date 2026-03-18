<?php

class Controller {
    
    /**
     * Render a view file
     */
    protected function view($path, $data = []) {
        extract($data);
        $file = __DIR__ . '/../../views/' . $path . '.php';
        if (file_exists($file)) {
            require_once $file;
        } else {
            die("View not found: " . $path);
        }
    }

    /**
     * Redirect helper using dynamic base path
     */
    protected function redirect($url) {
        // Find if this URL already contains base_url pattern
        $base = base_url();
        $basePath = parse_url($base, PHP_URL_PATH);
        
        if (strpos($url, $basePath) !== 0) {
            $url = base_url($url);
        }

        header("Location: $url");
        exit;
    }
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
