<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
//$routes->get('{locale}', 'Home::landing');

/* Blog */
$routes->get('demo', 'Blog::index');
