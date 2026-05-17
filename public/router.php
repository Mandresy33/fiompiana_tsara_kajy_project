<?php
$uri = $_SERVER['REQUEST_URI'];
$file = __DIR__ . parse_url($uri, PHP_URL_PATH);

// Si le fichier statique existe (css, js, image), on le sert directement
if (is_file($file)) {
    return false; // PHP built-in sert le fichier tel quel
}

// Sinon on passe tout à index.php
require __DIR__ . '/index.php';