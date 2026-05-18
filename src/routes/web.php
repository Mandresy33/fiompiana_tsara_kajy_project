<?php
/** @var \App\Core\Router $router */

$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');
$router->get('/login', 'AuthController@index');      // ← ajouter
$router->post('/login', 'AuthController@store');     // ← ajouter (formulaire)
$router->get('/logout', 'AuthController@logout');
$router->get('/welcome', 'AuthController@welcome');  // ← ajouter