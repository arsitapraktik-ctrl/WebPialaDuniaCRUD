<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/artikel', 'Artikel::index');
$routes->get('/artikel/(:num)', 'Artikel::detail/$1');
$routes->get('/admin/artikel', 'Admin\Artikel::index');
$routes->get('/admin/artikel/create', 'Admin\Artikel::create');
$routes->post('/admin/artikel/store', 'Admin\Artikel::store');
$routes->get('/admin/artikel/edit/(:num)', 'Admin\Artikel::edit/$1');
$routes->post('/admin/artikel/update/(:num)', 'Admin\Artikel::update/$1');
$routes->get('/admin/artikel/delete/(:num)', 'Admin\Artikel::delete/$1');
