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
$router->get('/supplier/dashboard', 'SupplierController@dashboard');
$router->get('/supplier/store/new',  'SupplierController@newStore');
$router->post('/supplier/store/new', 'SupplierController@createStore');

$router->get('/supplier/store/{id}/edit',   'SupplierController@editStore');
$router->post('/supplier/store/{id}/edit',  'SupplierController@updateStore');
$router->post('/supplier/store/{id}/delete','SupplierController@deleteStore');

// Store dashboard
$router->get('/store/{id}',                  'StoreController@dashboard');

// Produits
$router->get('/store/{id}/products',         'StoreController@products');
$router->get('/store/{id}/products/new',     'StoreController@newProduct');
$router->post('/store/{id}/products/new',    'StoreController@createProduct');
$router->get('/store/{id}/products/{pid}/edit',  'StoreController@editProduct');
$router->post('/store/{id}/products/{pid}/edit', 'StoreController@updateProduct');
$router->post('/store/{id}/products/{pid}/delete','StoreController@deleteProduct');

// Stocks
$router->get('/store/{id}/stocks',           'StoreController@stocks');
$router->post('/store/{id}/stocks/{pid}',    'StoreController@updateStock');

// Commandes
$router->get('/store/{id}/orders',           'StoreController@orders');

// Clients & notifications
$router->get('/store/{id}/clients',          'StoreController@clients');
$router->post('/store/{id}/clients/notify',  'StoreController@sendNotification');