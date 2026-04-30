<?php

namespace App;

class Router {
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];
    
    public function get($route, $controller, $action) {
        $this->routes['GET'][$route] = ['controller' => $controller, 'action' => $action];
    }

    public function post($route, $controller, $action) {
        $this->routes['POST'][$route] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        // Remove query string
        $uri = explode('?', $uri)[0];
        // Remove leading/trailing slashes
        $uri = trim($uri, '/');
        // Split by /
        $parts = explode('/', $uri);
        // Find the last two parts for the route key
        $count = count($parts);
        $routeKey = ($count >= 2) ? $parts[$count-2] . '/' . $parts[$count-1] : $parts[0];

        if (isset($this->routes[$method][$routeKey])) {
            $controller = $this->routes[$method][$routeKey]['controller'];
            $action = $this->routes[$method][$routeKey]['action'];
            $controller->$action();
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}


?>