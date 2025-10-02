<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/order', 'OrderController::index');
$routes->post('/order/startOrder', 'OrderController::startOrder', ['filter' => 'auth']);  
$routes->post('/order/addToCart', 'OrderController::addToCart', ['filter' => 'auth']);
$routes->get('/order/showCart/(:num)/(:any)', 'OrderController::showCart/$1/$2', ['filter' => 'auth']);
$routes->post('/order/checkoutSelected/(:num)/(:any)', 'OrderController::checkoutSelected/$1/$2', ['filter' => 'auth']); // Rute untuk checkout dengan notes
$routes->post('/order/deleteSelected/(:num)/(:any)', 'OrderController::deleteSelected/$1/$2', ['filter' => 'auth']); // Rute untuk delete
$routes->get('/order/form', 'OrderController::orderForm', ['filter' => 'auth']);

$routes->get('/carts', 'CartController::index', ['filter' => 'auth']);

$routes->get('/orders-laporan', 'LaporanController::index', ['filter' => 'auth']);

$routes->get('/admin/login', 'AdminController::login');
$routes->post('/admin/login', 'AdminController::authenticate');
$routes->get('/admin/dashboard', 'AdminController::dashboard', ['filter' => 'auth']);
$routes->get('/admin/logout', 'AdminController::logout');
