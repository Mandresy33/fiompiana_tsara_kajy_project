<?php
/** @var \App\Core\Router $router */

$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');
$router->get('/login', 'AuthController@index');
$router->get('/about', 'AboutController@index');
$router->get('/project', 'HomeController@project');
$router->post('/login', 'AuthController@store'); 
$router->get('/logout', 'AuthController@logout');
$router->get('/register', 'AuthController@register');  
$router->post('/register', 'AuthController@registerStore');
$router->get('/supplier/dashboard', 'SupplierController@dashboard');
$router->get('/supplier/store/new',  'SupplierController@newStore');
$router->post('/supplier/store/new', 'SupplierController@createStore');

$router->get('/supplier/store/{id}/edit',   'SupplierController@editStore');
$router->post('/supplier/store/{id}/edit',  'SupplierController@updateStore');
$router->post('/supplier/store/{id}/delete','SupplierController@deleteStore');

// Dashboard magasin
$router->get('/store/{id}',                          'StoreController@dashboard');

// Marketplace client
$router->get('/marketplace',                         'MarketPlaceController@index');
$router->get('/marketplace/search',                  'MarketPlaceController@search');
$router->get('/marketplace/show/{id}',               'MarketPlaceController@show');
$router->get('/marketplace/orders',                  'MarketPlaceController@myOrders');
$router->get('/marketplace/orders/{id}',             'MarketPlaceController@orderDetail');
$router->post('/marketplace/order',                  'MarketPlaceController@createOrder');
 
// Produits
$router->get('/store/{id}/products',                 'StoreController@products');
$router->get('/store/{id}/products/new',             'StoreController@newProduct');
$router->post('/store/{id}/products/new',            'StoreController@createProduct');
$router->get('/store/{id}/products/{pid}/edit',      'StoreController@editProduct');
$router->post('/store/{id}/products/{pid}/edit',     'StoreController@updateProduct');
$router->post('/store/{id}/products/{pid}/delete',   'StoreController@deleteProduct');
 
// Stocks
$router->get('/store/{id}/stocks',                   'StoreController@stocks');
$router->post('/store/{id}/stocks/{pid}',            'StoreController@updateStock');
 
// Commandes
$router->get('/store/{id}/orders',                   'StoreController@orders');
$router->get('/store/{id}/orders/{oid}',             'StoreController@orderDetail');
$router->post('/store/{id}/orders/{oid}/paid',       'StoreController@markPaid');
 
// Clients & notifications
$router->get('/store/{id}/clients',                  'StoreController@clients');
$router->post('/store/{id}/clients/new',             'StoreController@createClient');
$router->post('/store/{id}/clients/{cid}/edit',      'StoreController@updateClient');
$router->post('/store/{id}/clients/{cid}/delete',    'StoreController@deleteClient');
$router->post('/store/{id}/clients/notify',          'StoreController@sendNotification');

// ═══════════════════════════════════════════════════════
// ESPACE ADMINISTRATEUR
// ═══════════════════════════════════════════════════════
$router->get('/admin/dashboard',                         'AdminController@dashboard');
$router->get('/admin/users',                             'AdminController@users');
$router->post('/admin/users/{id}/toggle-status',         'AdminController@toggleUserStatus');
$router->post('/admin/users/{id}/delete',                'AdminController@deleteUser');

$router->get('/admin/trainings',                         'AdminController@trainings');
$router->get('/admin/trainings/new',                     'AdminController@newTraining');
$router->post('/admin/trainings/new',                    'AdminController@createTraining');
$router->get('/admin/trainings/{id}/edit',               'AdminController@editTraining');
$router->post('/admin/trainings/{id}/edit',              'AdminController@updateTraining');
$router->post('/admin/trainings/{id}/delete',            'AdminController@deleteTraining');

// Prix de référence marché (alimentent le module Simulation — UC-04)
$router->get('/admin/market-prices',                     'AdminController@marketPrices');
$router->post('/admin/market-prices/{id}/edit',          'AdminController@updateMarketPrice');

// ═══════════════════════════════════════════════════════
// ESPACE ÉLEVEUR — Gestion de projet & simulation
// (P-04 à P-12 du sitemap — sans vente, sans forum)
// ═══════════════════════════════════════════════════════

// P-04 — Mes projets
$router->get('/farmer/projects',                      'FarmerController@projects');

// P-05 — Nouveau projet (+ UC-04 déclenche la simulation)
$router->get('/farmer/projects/new',                  'FarmerController@newProject');
$router->post('/farmer/projects/new',                 'FarmerController@createProject');

// P-06 — Rapport de simulation
$router->get('/farmer/projects/{id}/simulation',       'FarmerController@simulationReport');

// P-07 — Validation / démarrage (Brouillon → Actif)
$router->post('/farmer/projects/{id}/validate',        'FarmerController@validateProject');

// P-08 — Annulation du projet
$router->get('/farmer/projects/{id}/cancel',           'FarmerController@cancelConfirm');
$router->post('/farmer/projects/{id}/cancel',          'FarmerController@cancelProject');
$router->post('/farmer/projects/{id}/resume',          'FarmerController@resumeProject');

// P-09 — Tableau de bord financier du projet
$router->get('/farmer/projects/{id}',                  'FarmerController@dashboard');
$router->get('/farmer/projects/{id}/export',           'FarmerController@exportFinancials');

// P-10 — Suivi journalier
$router->get('/farmer/projects/{id}/monitoring',       'FarmerController@dailyMonitoring');
$router->post('/farmer/projects/{id}/monitoring',      'FarmerController@storeDailyMonitoring');

// P-11 — Centre d'alertes intelligentes
$router->get('/farmer/alerts',                         'FarmerController@alertsCenter');
$router->post('/farmer/alerts/{id}/read',              'FarmerController@markAlertRead');

// P-12 — Historique des projets
$router->get('/farmer/history',                        'FarmerController@history');

// FTK13/17 — Demandes clients (côté éleveur)
$router->get('/farmer/demands',                         'FarmerController@demandsList');
$router->post('/farmer/demands/{id}/accept',             'FarmerController@acceptDemand');

// ═══════════════════════════════════════════════════════
// ESPACE CLIENT E-VIDY — Publication de demandes d'achat
// ═══════════════════════════════════════════════════════

// FTK12 — Mes demandes (liste)
$router->get('/client/demands',                          'ClientController@index');

// FTK12 — Nouvelle demande
$router->get('/client/demands/new',                      'ClientController@newDemand');
$router->post('/client/demands/new',                     'ClientController@createDemand');

// FTK13 — Consultation détaillée, modification, suppression
$router->get('/client/demands/{id}',                     'ClientController@show');
$router->get('/client/demands/{id}/edit',                'ClientController@editDemand');
$router->post('/client/demands/{id}/edit',                'ClientController@updateDemand');
$router->post('/client/demands/{id}/delete',              'ClientController@deleteDemand');

// ═══════════════════════════════════════════════════════
// GUIDE ET FICHES DE FORMATION — FTK16 (accessible sans compte)
// ═══════════════════════════════════════════════════════
$router->get('/guide',                                   'GuideController@index');
$router->get('/guide/{id}',                               'GuideController@show');

// FTK15 — Forum communautaire
$router->get('/forum',                                    'ForumController@index');
$router->get('/forum/new',                                'ForumController@newSubject');
$router->post('/forum/new',                               'ForumController@createSubject');
$router->get('/forum/{id}',                               'ForumController@show');
$router->post('/forum/{id}/reply',                        'ForumController@reply');