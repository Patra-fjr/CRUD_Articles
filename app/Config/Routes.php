<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//CRUD Articles
$routes->get('/articles', 'ArticlesController::index');
$routes->get('/articles/create', 'ArticlesController::create');
$routes->post('/articles/store', 'ArticlesController::store');
$routes->get('/articles/edit/(:num)', 'ArticlesController::edit/$1');
$routes->post('/articles/update/(:num)', 'ArticlesController::update/$1');
$routes->get('/articles/delete/(:num)', 'ArticlesController::delete/$1');
