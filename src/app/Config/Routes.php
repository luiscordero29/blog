<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Blog::index', ['as' => 'blog.index']);
$routes->get('/lang/(:segment)', 'Blog::lang/$1');