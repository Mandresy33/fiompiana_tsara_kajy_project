<?php
/** @var \App\Core\Router $router */

$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');
$router->get('/login', 'AuthController@index');
$router->post('/login', 'AuthController@store'); 
$router->get('/logout', 'AuthController@logout');
$router->get('/welcome', 'AuthController@welcome');
$router->get('/register', 'AuthController@register');  
$router->post('/register', 'AuthController@registerStore');