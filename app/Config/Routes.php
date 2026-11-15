<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');

// Auth Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/processLogin', 'Auth::processLogin');
$routes->get('auth/logout', 'Auth::logout');

// Dashboard (Protected — both roles)
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->post('dashboard/kendala/(:num)/selesai', 'Dashboard::resolveKendala/$1', ['filter' => 'auth:admin']);

// ============================================
// ADMIN-ONLY ROUTES
// ============================================

// Employees CRUD (Admin only)
$routes->group('employees', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Employees::index');
    $routes->get('create', 'Employees::create');
    $routes->post('store', 'Employees::store');
    $routes->get('edit/(:num)', 'Employees::edit/$1');
    $routes->post('update/(:num)', 'Employees::update/$1');
    $routes->post('delete/(:num)', 'Employees::delete/$1');
});

// Assignments CRUD (Admin only)
$routes->group('assignments', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Assignments::index');
    $routes->get('create', 'Assignments::create');
    $routes->post('store', 'Assignments::store');
    $routes->get('edit/(:num)', 'Assignments::edit/$1');
    $routes->post('update/(:num)', 'Assignments::update/$1');
    $routes->post('reopen/(:num)', 'Assignments::reopen/$1');
    $routes->post('delete/(:num)', 'Assignments::delete/$1');
});

// Projects CRUD (Admin only)
$routes->group('projects', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Projects::index');
    $routes->get('create', 'Projects::create');
    $routes->post('store', 'Projects::store');
    $routes->get('edit/(:num)', 'Projects::edit/$1');
    $routes->post('update/(:num)', 'Projects::update/$1');
    $routes->post('delete/(:num)', 'Projects::delete/$1');
});

// ============================================
// EMPLOYEE-ONLY ROUTES
// ============================================

// Profile (Employee only)
$routes->group('profile', ['filter' => 'auth:employee'], static function ($routes) {
    $routes->get('/', 'EmployeeProfile::index');
    $routes->post('update', 'EmployeeProfile::update');
});

// Progress (Employee only)
$routes->group('progress', ['filter' => 'auth:employee'], static function ($routes) {
    $routes->get('/', 'EmployeeProgress::index');
    $routes->get('history/(:num)', 'EmployeeProgress::history/$1');
    $routes->post('store', 'EmployeeProgress::store');
});
