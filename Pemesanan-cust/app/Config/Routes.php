<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// read data

$routes->get('/order', 'OrderController::index');
$routes->post('/order/startOrder', 'OrderController::startOrder');  
$routes->post('/order/addToCart', 'OrderController::addToCart');
$routes->get('/order/showCart/(:num)/(:any)', 'OrderController::showCart/$1/$2');
$routes->post('/order/checkoutSelected/(:num)/(:any)', 'OrderController::checkoutSelected/$1/$2'); // Rute untuk checkout dengan notes
$routes->post('/order/deleteSelected/(:num)/(:any)', 'OrderController::deleteSelected/$1/$2'); // Rute untuk delete

$routes->get('/order/form', 'OrderController::orderForm');
