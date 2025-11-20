<?php

if (!function_exists('view')) {
    function view(string $name, array $data = [], array $options = [])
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
    function redirect(string $uri = '', ?string $method = 'auto', ?int $code = null)
    {
        $response = service('response');
        $codes = [
            'refresh' => 303,
            'post'    => 307,
            'get'     => 302,
        ];

        if (empty($code)) {
            $code = $codes[strtolower($method)] ?? 302;
        }

        return $response->redirect($uri, $method, $code);
    }
}

if (!function_exists('service')) {
    function service(string $name, ...$arguments)
    {
        return Services::$name(...$arguments);
    }
}

if (!function_exists('config')) {
    function config(string $class)
    {
        $class = 'Config\\' . $class;
        return new $class();
    }
}

if (!function_exists('session')) {
    function session(string $key = null)
    {
        $session = session();

        if (is_null($key)) {
            return $session;
        }

        return $session->get($key);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return 'X-CSRF-TOKEN';
    }
}

if (!function_exists('csrf_hash')) {
    function csrf_hash(): string
    {
        $session = $_SESSION ?? [];
        return $session['csrf_hash'] ?? '';
    }
}

if (!function_exists('route_to')) {
    function route_to(string $routeName, ...$params): string
    {
        return '/' . $routeName;
    }
}

if (!function_exists('base_url')) {
    function base_url(string $uri = '', ?string $protocol = null): string
    {
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
        return rtrim($baseUrl, '/') . '/' . ltrim($uri, '/');
    }
}

if (!function_exists('site_url')) {
    function site_url(string $uri = ''): string
    {
        return base_url($uri);
    }
}
