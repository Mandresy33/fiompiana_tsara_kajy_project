<?php
// Configuration globale de l'application

define('APP_NAME', $_ENV['APP_NAME'] ?? 'Fiompiana Tsara Kajy');
define('APP_ENV',  $_ENV['APP_ENV']  ?? 'production');
define('APP_DEBUG', ($_ENV['APP_DEBUG'] ?? 'false') === 'true');

if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
