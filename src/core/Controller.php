<?php
namespace App\Core;

class Controller
{
    /**
     * Layouts disponibles : nom => [header, footer]
     * Centralisé ici pour éviter la duplication et faciliter l'ajout
     * d'un nouveau layout à un seul endroit (au lieu d'un if/elseif dispersé).
     */
    private const LAYOUTS = [
        'default'     => ['header.php',             'footer.php'],
        'auth'        => ['header_auth.php',        'footer_auth.php'],
        'supplier'    => ['header_supplier.php',    'footer_supplier.php'],
        'store'       => ['header_store.php',       'footer_supplier.php'],
        'farmer'      => ['header_farmer.php',      'footer_farmer.php'],
        'client'      => ['header_client.php',      'footer_farmer.php'],
        'admin'       => ['header_admin.php',       'footer_farmer.php'],
        'marketplace' => ['header_marketplace.php', 'footer.php'],
    ];

    protected function render(string $view, array $data = [], string $layout = 'default'): void
    {
        extract($data);

        $basePath = dirname(__DIR__);
        $viewPath = $basePath . "/views/{$view}.php";

        if (!file_exists($viewPath)) {
            $this->abort(500, "Vue introuvable : {$view}");
            return;
        }

        [$headerFile, $footerFile] = self::LAYOUTS[$layout] ?? self::LAYOUTS['default'];
        $headerPath = $basePath . "/views/layouts/{$headerFile}";
        $footerPath = $basePath . "/views/layouts/{$footerFile}";

        try {
            ob_start();
            require $viewPath;
            $content = ob_get_clean();

            require $headerPath;
            echo $content;
            require $footerPath;
        } catch (\Throwable $e) {
            // Nettoie le buffer en cas d'erreur au milieu du rendu, pour éviter
            // un affichage à moitié fait (HTML tronqué) devant l'utilisateur.
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            error_log('[Controller::render] ' . $e->getMessage());
            $this->abort(500, !empty($_ENV['APP_DEBUG']) ? $e->getMessage() : null);
        }
    }

    /**
     * Redirection HTTP simple et immédiate.
     */
    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    /**
     * Réponse JSON standardisée pour les endpoints AJAX/API.
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Affiche une page d'erreur propre (404/500) sans planter l'application.
     */
    protected function abort(int $code, ?string $message = null): void
    {
        http_response_code($code);

        $basePath  = dirname(__DIR__);
        $errorView = $basePath . "/views/errors/{$code}.php";

        if (!file_exists($errorView)) {
            echo "Erreur {$code}";
            exit;
        }

        $title = $code === 404 ? 'Page introuvable' : 'Une erreur est survenue';

        ob_start();
        require $errorView;
        $content = ob_get_clean();

        require $basePath . '/views/layouts/header.php';
        echo $content;
        require $basePath . '/views/layouts/footer.php';
        exit;
    }
}