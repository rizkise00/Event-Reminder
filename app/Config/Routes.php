<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home/Login route
$routes->get('/', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->post('/do-login', 'Auth::doLogin');
$routes->post('/do-register', 'Auth::doRegister');
$routes->post('/logout', 'Auth::logout');

// Dashboard routes
$routes->get('/dashboard', 'Dashboard::index');

// Event routes
$routes->get('/event/create', 'EventController::create');
$routes->post('/event/store', 'EventController::store');
$routes->get('/event/edit/(:num)', 'EventController::edit/$1');
$routes->post('/event/update/(:num)', 'EventController::update/$1');
$routes->get('/event/delete/(:num)', 'EventController::delete/$1');
