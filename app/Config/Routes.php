<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------- AUTH PAGES ----------
$routes->get('/', 'Home::index', ['filter' => 'noauth']);
$routes->match(['get','post'], 'login', 'Home::login', ['filter' => 'noauth']);
$routes->match(['get','post'], 'signup', 'Home::signup', ['filter' => 'noauth']);
$routes->get('logout', 'Home::logout');

// ---------- DASHBOARD ----------
$routes->get('dashboard', 'Home::dashboard', ['filter' => 'auth']);

// ---------- CRUD ROUTES ----------
$routes->get('edit/(:num)', 'Home::edit/$1', ['filter' => 'auth']);
$routes->post('update/(:num)', 'Home::update/$1', ['filter' => 'auth']);
$routes->get('delete/(:num)', 'Home::delete/$1', ['filter' => 'auth']);

// ---------- EXPORT TO EXCEL ----------
$routes->match(['get','post'], 'exportuserdata', 'Home::exportuserdata', ['filter' => 'auth']);


