<?php

session_start();           // ← ajouter en tout premier
define('ROOT_PATH', dirname(__DIR__));

// Autoload Composer
require ROOT_PATH . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->safeLoad();

// Charger la config
require ROOT_PATH . '/config/app.php';

// Instancier le router
$router = new App\Core\Router();

// Charger les routes
require ROOT_PATH . '/src/routes/web.php';

// Dispatcher la requête
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);