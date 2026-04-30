<?php

namespace App;

class Router {

    protected $routes = [];

    public function get($route, $controller, $action) {
        $this->routes[$route] = [
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch() {
        $uri = basename($_SERVER['REQUEST_URI']);
        $method = $_SERVER['REQUEST_METHOD'];
        $route = $this->routes[$uri] ?? null;

        if (!isset($route)) {
            echo "404 Not Found";
            return;
        }

        $controller = $route['controller'];
        $action = $route['action'];
        $controller->$action();
    }
}

?>