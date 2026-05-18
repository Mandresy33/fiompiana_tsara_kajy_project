<?php
namespace App\Core;
class Database
{
    private static ?Database $instance = null;
    private \PDO $pdo;

    private function __construct()
    {
        // Réutilise getConnection() depuis config/app.php
        require_once dirname(__DIR__, 2) . '/config/app.php';
        $this->pdo = getConnection();
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getPdo(): \PDO
    {
        return $this->pdo;
    }
}