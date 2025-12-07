<?php
namespace App\Core;

class Router
{
    private $routes = ['GET' => [], 'POST' => []];

    public function get($uri, $handler) { $this->routes['GET'][$this->normalize($uri)] = $handler; }
    public function post($uri, $handler) { $this->routes['POST'][$this->normalize($uri)] = $handler; }

    private function normalize($uri)
    {
        $u = parse_url($uri, PHP_URL_PATH);
        return rtrim($u, '/') ?: '/';
    }

    public function dispatch($uri, $method)
    {
        $path = $this->normalize($uri);
        $handler = $this->routes[$method][$path] ?? null;
        if (!$handler) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }
        list($class, $action) = explode('@', $handler);
        if (!class_exists($class)) {
            http_response_code(500);
            echo "Handler class $class not found.";
            return;
        }
        $controller = new $class();
        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo "Handler action $action not found.";
            return;
        }
        $controller->$action();
    }
}