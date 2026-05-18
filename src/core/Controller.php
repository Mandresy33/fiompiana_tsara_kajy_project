<?php
namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'default'): void
    {
        extract($data);

        $basePath   = dirname(__DIR__);
        $viewPath   = $basePath . "/views/{$view}.php";

        // Choisir le bon layout
        if ($layout === 'auth') {
            $headerPath = $basePath . "/views/layouts/header_auth.php";
            $footerPath = $basePath . "/views/layouts/footer_auth.php";
        } else {
            $headerPath = $basePath . "/views/layouts/header.php";
            $footerPath = $basePath . "/views/layouts/footer.php";
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require $headerPath;
        echo $content;
        require $footerPath;
    }
}