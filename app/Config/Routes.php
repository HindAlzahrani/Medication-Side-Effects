<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'Home::index');
$routes->post('login', 'Home::loginPost', ['as' => 'login.post']);
