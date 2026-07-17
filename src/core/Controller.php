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
        }elseif ($layout === 'supplier') {
            $headerPath = $basePath . "/views/layouts/header_supplier.php";
            $footerPath = $basePath . "/views/layouts/footer_supplier.php";
        }elseif ($layout === 'store') {
            $headerPath = $basePath . "/views/layouts/header_store.php";
            $footerPath = $basePath . "/views/layouts/footer_supplier.php";
        } elseif ($layout === 'farmer') {
            $headerPath = $basePath . "/views/layouts/header_farmer.php";
            $footerPath = $basePath . "/views/layouts/footer_farmer.php";
        } elseif ($layout === 'marketplace') {
                $headerPath = $basePath . "/views/layouts/header_marketplace.php";
            $footerPath = $basePath . "/views/layouts/footer.php";
        }   
        else {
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