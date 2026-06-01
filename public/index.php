<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
define('ROOT_PATH', dirname(__DIR__));


require ROOT_PATH . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->safeLoad();

require ROOT_PATH . '/config/app.php';

// ── Gestion de session en base de données ──
$db      = App\Core\Database::getInstance();         // votre classe Database existante
$handler = new App\Core\DatabaseSessionHandler(
    $db->getPdo(),
    3600    // durée de vie : 1 heure
);

session_set_save_handler($handler, true);   // brancher le handler
session_start();                             // démarrer la session

// ── Router ──
$router = new App\Core\Router();
require ROOT_PATH . '/src/routes/web.php';

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$router->dispatch($uri, $method);