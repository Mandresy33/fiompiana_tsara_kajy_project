<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, string $action): void
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, string $action): void
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch(string $uri, string $method): void
    {
        // Ignore la query string pour le matching de route
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        // Retire le trailing slash (sauf racine) pour uniformiser les URLs
        if ($uri !== '/' && str_ends_with($uri, '/')) {
            $uri = rtrim($uri, '/');
        }

        try {
            foreach ($this->routes[$method] ?? [] as $route => $action) {

                // Convertir {id} en regex
                $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $route);
                $pattern = '#^' . $pattern . '$#';

                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches); // retirer le match complet

                    if (!str_contains($action, '@')) {
                        throw new \RuntimeException("Action de route invalide : {$action}");
                    }

                    [$controllerName, $methodName] = explode('@', $action);
                    $class = "App\\Controllers\\{$controllerName}";

                    if (!class_exists($class)) {
                        $this->renderError(500, "Contrôleur introuvable : {$controllerName}");
                        return;
                    }

                    $controller = new $class();

                    if (!method_exists($controller, $methodName)) {
                        $this->renderError(500, "Méthode introuvable : {$controllerName}@{$methodName}");
                        return;
                    }

                    $controller->$methodName(...$matches); // passer les paramètres d'URL
                    return;
                }
            }

            // Aucune route ne correspond
            $this->renderError(404, "La page demandée est introuvable.");

        } catch (\Throwable $e) {
            // Filet de sécurité global : n'importe quelle erreur non gérée
            // (DB indisponible, exception métier, etc.) affiche une page propre
            // au lieu d'un écran blanc ou d'une trace brute.
            error_log('[Router] ' . $e->getMessage());
            $debug = !empty($_ENV['APP_DEBUG']);
            $this->renderError(500, $debug ? $e->getMessage() : null);
        }
    }

    /**
     * Affiche une page d'erreur cohérente avec le design du site
     * (au lieu d'un simple echo texte brut).
     */
    private function renderError(int $code, ?string $message = null): void
    {
        http_response_code($code);

        $basePath = dirname(__DIR__);
        $viewFile = $basePath . "/views/errors/{$code}.php";

        if (!file_exists($viewFile)) {
            // Ultime filet de sécurité si même la vue d'erreur manque
            echo "Erreur {$code}" . ($message ? " — " . htmlspecialchars($message) : '');
            return;
        }

        $title = $code === 404 ? 'Page introuvable' : 'Une erreur est survenue';

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $basePath . '/views/layouts/header.php';
        echo $content;
        require $basePath . '/views/layouts/footer.php';
    }
}