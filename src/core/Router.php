<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function get(string $uri, string $action): void {
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, string $action): void {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch(string $uri, string $method): void {
        $route = $this->routes[$method][$uri] ?? null;

        if (!$route) {
            http_response_code(404);
            echo "404 — Page introuvable";
            return;
        }

        // Format attendu : "HomeController@index"
        [$controllerName, $methodName] = explode('@', $route);
        $class = "App\\Controllers\\$controllerName";

        $controller = new $class();
        $controller->$methodName();
    }
}