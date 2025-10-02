<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('programstudi', 'Programstudi::index');
$routes->get('matakuliah', 'Matakuliah::index');
$routes->get('tambah-programstudi', 'Programstudi::tambah');
$routes->post('tambah-programstudi', 'Programstudi::tambah');

$routes->get('tambah-matakuliah', 'Matakuliah::tambah');
$routes->post('tambah-matakuliah', 'Matakuliah::tambah');
$routes->get('tambah-matakuliah', 'Matakuliah::tambah');


