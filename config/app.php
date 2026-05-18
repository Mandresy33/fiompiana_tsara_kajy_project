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

function getConnection(): PDO {
    $host     = $_ENV['DB_HOST']     ?? 'localhost';
    $port     = $_ENV['DB_PORT']     ?? '5432';
    $dbname   = $_ENV['DB_NAME']     ?? 'fiompiana_tsara_kajy';
    $user     = $_ENV['DB_USER']     ?? 'mandresy';
    $password = $_ENV['DB_PASS']     ?? '';

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

    try {
        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
