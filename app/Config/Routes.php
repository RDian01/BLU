<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false); // Pastikan ini false untuk keamanan

// Rute untuk autentikasi
$routes->get('login', 'Auth::index');       // Tampilkan form login
$routes->post('login', 'Auth::process');    // Proses login
$routes->get('logout', 'Auth::logout');     // Logout
$routes->get('register', 'RegisterController::index');
$routes->post('register', 'RegisterController::store');
$routes->get('forgot-password', 'ForgotPasswordController::index');
$routes->post('forgot-password', 'ForgotPasswordController::send');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/dashboard/admin', 'Dashboard::admin');
$routes->get('/dashboard/bendahara', 'Dashboard::bendahara');
$routes->get('/dashboard/user', 'Dashboard::user');
$routes->get('/dashboard/logout', 'LoginController::logout');

$routes->get('/login', 'LoginController::index');
$routes->post('/login/auth', 'LoginController::auth');
$routes->get('logout', 'LoginController::logout');

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'DashboardController::index');
    $routes->get('/logout', 'LoginController::logout');
});