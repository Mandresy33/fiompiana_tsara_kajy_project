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
        foreach ($this->routes[$method] ?? [] as $route => $action) {

            // Convertir {id} en regex
            $pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // retirer le match complet

                [$controllerName, $methodName] = explode('@', $action);
                $class = "App\\Controllers\\$controllerName";

                $controller = new $class();
                $controller->$methodName(...$matches); // passer l'id en paramètre
                return;
            }
        }

        http_response_code(404);
        echo "404 — Page introuvable";
    }
}