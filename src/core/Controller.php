<?php
namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);

        $basePath   = dirname(__DIR__); // = src/
        $viewPath   = $basePath . "/views/{$view}.php";
        $headerPath = $basePath . "/views/layouts/header.php";
        $footerPath = $basePath . "/views/layouts/footer.php";

        // 1. Capturer le contenu de la vue
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // 2. Afficher dans le bon ordre : header → contenu → footer
        require $headerPath;
        echo $content;
        require $footerPath;
    }
}
