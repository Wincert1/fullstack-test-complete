<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Главная страница с комментариями
$routes->get('/', 'IndexController::index');

// Статические страницы
$routes->get('about', 'PageController::about');
$routes->get('contacts', 'PageController::contacts');

// API комментариев
$routes->get('api/comments', 'IndexController::list');
$routes->post('api/comments', 'IndexController::create');
$routes->delete('api/comments/(:num)', 'IndexController::delete/$1');
