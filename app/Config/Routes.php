<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * --------------------------------------------------------------------
 * Route Collections
 * --------------------------------------------------------------------
 * Routes are gathered by URI method and used by Router class.
 *
 * @var RouteCollection $routes
 */

$routes->group('api', ['namespace' => 'App\Controllers'], function ($routes) {
    // Employee routes
    $routes->get('employees', 'EmployeeController::index');
    $routes->post('employees', 'EmployeeController::store');
    $routes->get('employees/(:num)', 'EmployeeController::show/$1');
    $routes->put('employees/(:num)', 'EmployeeController::update/$1');
    $routes->delete('employees/(:num)', 'EmployeeController::delete/$1');

    // Transaction / Payout routes
    $routes->get('transactions', 'TransactionController::index');
    $routes->post('send-payout', 'TransactionController::sendPayout');

    // WhatsApp routes (proxied to Node.js server via cURL)
    $routes->get('whatsapp-status', 'TransactionController::status');
    $routes->get('qr-code', 'TransactionController::qrCode');
    $routes->post('logout', 'TransactionController::logout');

    // Message template routes
    $routes->get('message-template', 'TransactionController::messageTemplate');
    $routes->put('message-template', 'TransactionController::messageTemplate');

    // Report routes
    $routes->get('report/summary', 'TransactionController::reportSummary');
    $routes->get('report/export', 'TransactionController::reportExport');
});

$routes->get('/', 'HomeController::redirectToEmployees');
$routes->get('employees', 'HomeController::employees');
$routes->get('transactions', 'HomeController::transactions');
$routes->get('payout', 'HomeController::payout');
$routes->get('qr', 'HomeController::qr');
$routes->get('settings', 'HomeController::settings');
$routes->get('logout', 'HomeController::logout');
$routes->get('report', 'HomeController::report');
