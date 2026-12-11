<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages (Readers and Guests)
$routes->get('/', 'HomeController::index');
$routes->get('category/(:num)', 'HomeController::category/$1');
$routes->get('article/(:num)', 'HomeController::show/$1');

// Authentication
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

// Staff Dashboard & Article CRUD (Admin, Editor, Author only; Readers blocked)
$routes->group('admin', ['filter' => ['auth', 'role:Admin,Editor,Author']], static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('articles', 'Admin\ArticleController::index');
    $routes->get('articles/create', 'Admin\ArticleController::create');
    $routes->post('articles/store', 'Admin\ArticleController::store');
    $routes->get('articles/edit/(:num)', 'Admin\ArticleController::edit/$1');
    $routes->post('articles/update/(:num)', 'Admin\ArticleController::update/$1');
    $routes->post('articles/delete/(:num)', 'Admin\ArticleController::delete/$1');
    $routes->post('articles/submit/(:num)', 'Admin\ArticleController::submit/$1');
});

// Editor Review & Publishing (Admin and Editor only; Authors & Readers blocked)
$routes->group('admin', ['filter' => ['auth', 'role:Admin,Editor']], static function ($routes) {
    $routes->get('review', 'Admin\ArticleController::reviewQueue');
    $routes->post('articles/publish/(:num)', 'Admin\ArticleController::publish/$1');
    $routes->post('articles/reject/(:num)', 'Admin\ArticleController::reject/$1');
});

// Admin-only User & Category Management
$routes->group('admin', ['filter' => ['auth', 'role:Admin']], static function ($routes) {
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:num)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    $routes->get('users', 'Admin\UserController::index');
    $routes->get('users/create', 'Admin\UserController::create');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->post('users/delete/(:num)', 'Admin\UserController::delete/$1');
});
