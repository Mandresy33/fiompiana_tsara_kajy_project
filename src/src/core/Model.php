<?php
namespace App\Core;

// Fonction helper globale pour lire les variables d'environnement
if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $default;
    }
}

class Model
{
    protected ?Database $db = null;

    public function __construct()
    {
        // N'instancie la DB que si les credentials sont présents
        if (!empty($_ENV['DB_HOST']) && !empty($_ENV['DB_NAME'])) {
            $this->db = Database::getInstance();
        }
    }
}
