<?php

class Router {
    private static $routes = [];

    public static function get($uri, $action) {
        self::register('GET', $uri, $action);
    }

    public static function post($uri, $action) {
        self::register('POST', $uri, $action);
    }

    private static function register($method, $uri, $action) {
        // Support parameters like {id}
        $uri = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $uri);
        self::$routes[$method]['#^' . $uri . '$#'] = $action;
    }

    public static function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];
        // Fix for absolute URIs starting with // (e.g. //login) which parse_url treats as empty host
        if (str_starts_with($requestUri, '//')) {
            $requestUri = '/' . ltrim($requestUri, '/');
        }
        
        $uri = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        // Normalize multiple slashes (e.g., //login -> /login)
        $uri = preg_replace('#/+#', '/', $uri);

        // Calculate dynamic base path based on SCRIPT_NAME (index.php path)
        $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $basePath = rtrim($scriptName, '/');
        // Standardize root path
        if ($basePath === '/' || $basePath === '\\') $basePath = '';

        // Remove base path from URI to get the relative route
        if (!empty($basePath) && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
            if ($uri == '') {
                $uri = '/';
            }
        }
        if ($uri == '') $uri = '/';

        if (isset(self::$routes[$method])) {
            foreach (self::$routes[$method] as $pattern => $action) {
                if (preg_match($pattern, $uri, $matches)) {
                    list($controller, $method) = explode('@', $action);
                    
                    if (class_exists($controller)) {
                        $instance = new $controller();
                        if (method_exists($instance, $method)) {
                            // Filter named parameters
                            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                            call_user_func_array([$instance, $method], $params);
                            return;
                        }
                    }
                }
            }
        }

        // 404
        http_response_code(404);
        echo "404 Not Found";
    }
}
