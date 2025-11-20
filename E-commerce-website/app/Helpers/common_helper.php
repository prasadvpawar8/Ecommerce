<?php

/**
 * Common Helper Functions
 *
 * This file contains common helper functions used throughout the application.
 */

if (!function_exists('base_url')) {
    /**
     * Returns the base URL of the application
     */
    function base_url($uri = '')
    {
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . $host . '/' . ltrim($uri, '/');
    }
}

if (!function_exists('site_url')) {
    /**
     * Returns the site URL
     */
    function site_url($uri = '')
    {
        return base_url('index.php/' . ltrim($uri, '/'));
    }
}

if (!function_exists('current_url')) {
    /**
     * Returns the current URL
     */
    function current_url()
    {
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        return $scheme . $host . $uri;
    }
}

if (!function_exists('config')) {
    /**
     * Returns a config instance
     * Fixed recursive call - now instantiates the config class directly
     */
    function config($name)
    {
        $class = 'Config\\' . $name;
        if (class_exists($class)) {
            return new $class();
        }
        throw new Exception("Config class not found: {$class}");
    }
}

if (!function_exists('service')) {
    /**
     * Returns a service instance
     */
    function service($name, ...$arguments)
    {
        $serviceClass = 'CodeIgniter\\Services';
        if (method_exists($serviceClass, $name)) {
            return $serviceClass::$name(...$arguments);
        }
        throw new Exception("Service not found: {$name}");
    }
}

if (!function_exists('view')) {
    /**
     * Renders a view file
     */
    function view($name, $data = [], $options = [])
    {
        $viewPath = APPPATH . 'Views/' . str_replace('.', '/', $name) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new RuntimeException('View not found: ' . $viewPath);
        }

        extract($data);
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirects to a URL
     */
    function redirect($uri = '', $code = 302)
    {
        header("Location: " . base_url($uri), true, $code);
        exit;
    }
}

if (!function_exists('session')) {
    /**
     * Returns the session instance or gets a session value
     */
    function session($key = null)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($key === null) {
            return $_SESSION;
        }
        return $_SESSION[$key] ?? null;
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Returns the CSRF token name
     */
    function csrf_token()
    {
        return 'X-CSRF-TOKEN';
    }
}

if (!function_exists('csrf_hash')) {
    /**
     * Returns the CSRF hash
     */
    function csrf_hash()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['csrf_hash'] ?? '';
    }
}

if (!function_exists('old')) {
    /**
     * Returns old form data
     */
    function old($key, $default = '')
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['_old'][$key] ?? $default;
    }
}

if (!function_exists('auth')) {
    /**
     * Returns the authenticated user
     */
    function auth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('is_logged_in')) {
    /**
     * Checks if user is logged in
     */
    function is_logged_in()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user']);
    }
}

if (!function_exists('is_admin')) {
    /**
     * Checks if user is admin
     */
    function is_admin()
    {
        $user = auth();
        return $user && isset($user['role']) && $user['role'] === 'admin';
    }
}
