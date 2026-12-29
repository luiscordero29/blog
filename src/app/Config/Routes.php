<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Blog::index', ['as' => 'blog.index']);
$routes->get('/lang/(:segment)', 'Blog::lang/$1');

// Admin
$admin = config('AdminPaths');
$routes->get($admin->login, 'AuthAdmin::index', ['as' => 'admin.auth.index']);
$routes->post($admin->login, 'AuthAdmin::authenticate', ['filter' => 'csrf', 'as' => 'admin.auth.authenticate']);

$routes->group('admin', ['filter' => 'AuthAdmin'], static function ($routes) {
    $routes->get('/', static function () {
        return 'Bienvenido, ' . esc(session()->get('author'));
    }, ['as' => 'admin.home']);

    $routes->post('/auth/logout', 'AuthAdmin::logout', ['filter' => 'csrf']);
});