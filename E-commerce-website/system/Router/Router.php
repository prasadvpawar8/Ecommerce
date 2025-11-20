<?php

namespace CodeIgniter\Router;

class Router
{
    protected $routes = [];
    protected $config;

    public function __construct()
    {
        $this->loadRoutes();
    }

    protected function loadRoutes()
    {
        $routesFile = APPPATH . 'Config/Routes.php';
        if (file_exists($routesFile)) {
            $this->routes = [];
            include $routesFile;
        }
    }

    public function handle()
    {
        try {
            $uri = $this->parseUri();
            $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

            // Try to match route and execute controller
            $controller = $this->matchRoute($uri, $method);

            if ($controller) {
                return $this->executeController($controller);
            }

            return $this->handle404();
        } catch (\Exception $e) {
            return $this->handleError($e);
        }
    }

    protected function parseUri()
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Remove base path
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($basePath !== '/' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        return trim($uri, '/') ?: '/';
    }

    protected function matchRoute($uri, $method)
    {
        if ($uri === '' || $uri === '/') {
            return ['controller' => 'Frontend\Home', 'method' => 'index'];
        }

        $segments = explode('/', $uri);
        $controller = ucfirst($segments[0]);
        $method = $segments[1] ?? 'index';

        return ['controller' => "Frontend\\{$controller}", 'method' => $method];
    }

    protected function executeController($route)
    {
        $controllerClass = 'App\\Controllers\\' . $route['controller'];
        $method = $route['method'];

        if (class_exists($controllerClass)) {
            $controller = new $controllerClass();
            if (method_exists($controller, $method)) {
                return $controller->$method();
            } else {
                return $this->handle404("Method {$method} not found");
            }
        } else {
            return $this->handle404("Controller {$controllerClass} not found");
        }
    }

    protected function handle404($message = "404 - Page Not Found")
    {
        http_response_code(404);
        return $message;
    }

    protected function handleError($exception)
    {
        if (ENVIRONMENT === 'development') {
            http_response_code(500);
            return "Error: " . $exception->getMessage() . "\n" . $exception->getTraceAsString();
        } else {
            http_response_code(500);
            return "An error occurred. Please try again later.";
        }
    }
}
