<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

// Rute yang butuh Login
$routes->group('', ['filter' => 'authFilter'], function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->post('/stock/update', 'Stock::updateStock');
    $routes->post('log/delete/(:num)', 'Dashboard::deleteLog/$1');
    $routes->post('log/update/(:num)', 'Dashboard::updateLog/$1');
    $routes->get('/dashboard/exportPdf', 'Dashboard::exportPdf');
    $routes->post('/dashboard/createProduct', 'Dashboard::createProduct');
    $routes->post('/product/update/(:num)', 'Dashboard::updateProduct/$1');
    $routes->post('/product/delete/(:num)', 'Dashboard::deleteProduct/$1');
    $routes->post('stock/updateMaster', 'Stock::updateMaster');
});