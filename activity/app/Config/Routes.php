<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/add', 'AttendanceController::add');
$routes->get('/list', 'AttendanceController::list');
$routes->get('/report', 'AttendanceController::report');
$routes->get('/edit/(:num)', 'AttendanceController::edit/$1');
$routes->get('/delete/(:num)', 'AttendanceController::delete/$1');

$routes->post('/store', 'AttendanceController::store');
$routes->post('/update/(:num)', 'AttendanceController::update/$1');
$routes->post('/record', 'AttendanceController::record');
