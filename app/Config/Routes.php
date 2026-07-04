<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ============================================
// Public Routes
// ============================================
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');
$routes->get('/logout', 'Auth::logout');

// ============================================
// User Routes (protected by auth filter)
// ============================================
$routes->get('/profile', 'User::profile');
$routes->post('/profile/update', 'User::updateProfile');
$routes->get('/test', 'Test::index');
$routes->get('/test/start/(:alpha)', 'Test::start/$1');
$routes->post('/test/submit', 'Test::submit');
$routes->get('/test/result/(:num)', 'Test::result/$1');
$routes->get('/history', 'Test::history');

// ============================================
// Admin Routes (protected by admin filter)
// ============================================
$routes->group('admin', function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    // Questions CRUD
    $routes->get('questions', 'Admin\Questions::index');
    $routes->get('questions/create', 'Admin\Questions::create');
    $routes->post('questions/store', 'Admin\Questions::store');
    $routes->get('questions/edit/(:num)', 'Admin\Questions::edit/$1');
    $routes->post('questions/update/(:num)', 'Admin\Questions::update/$1');
    $routes->get('questions/delete/(:num)', 'Admin\Questions::delete/$1');

    // Personality Types CRUD
    $routes->get('personality-types', 'Admin\PersonalityTypes::index');
    $routes->get('personality-types/create', 'Admin\PersonalityTypes::create');
    $routes->post('personality-types/store', 'Admin\PersonalityTypes::store');
    $routes->get('personality-types/edit/(:num)', 'Admin\PersonalityTypes::edit/$1');
    $routes->post('personality-types/update/(:num)', 'Admin\PersonalityTypes::update/$1');
    $routes->get('personality-types/delete/(:num)', 'Admin\PersonalityTypes::delete/$1');

    // Results
    $routes->get('results', 'Admin\Results::index');

    // Users
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users/store', 'Admin\Users::store');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    $routes->get('users/show/(:num)', 'Admin\Users::show/$1');
    $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');
});
