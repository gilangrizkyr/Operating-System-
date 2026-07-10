<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Public Web Auth Routes
$routes->get('login', '\App\Controllers\Web\Auth::showLogin');
$routes->post('login', '\App\Controllers\Web\Auth::login');
$routes->get('register', '\App\Controllers\Web\Auth::showRegister');
$routes->post('register', '\App\Controllers\Web\Auth::register');
$routes->get('logout', '\App\Controllers\Web\Auth::logout');

// Secure Web Routes (Session Protected)
$routes->group('', ['filter' => 'sessionAuth'], function (RouteCollection $routes) {
    $routes->get('dashboard', '\App\Controllers\Web\Dashboard::index');
    $routes->get('pos', '\App\Controllers\Web\Pos::index');
    
    // Inventory Web Routes
    $routes->get('inventory', '\App\Controllers\Web\Inventory::index');
    $routes->post('inventory/product/save', '\App\Controllers\Web\Inventory::saveProduct');
    $routes->get('inventory/product/delete/(:any)', '\App\Controllers\Web\Inventory::deleteProduct/$1');
    $routes->post('inventory/raw/save', '\App\Controllers\Web\Inventory::saveRawMaterial');
    $routes->get('inventory/raw/delete/(:any)', '\App\Controllers\Web\Inventory::deleteRawMaterial/$1');
    $routes->post('inventory/recipe/save', '\App\Controllers\Web\Inventory::saveRecipe');
    $routes->get('inventory/recipe/delete/(:any)', '\App\Controllers\Web\Inventory::deleteRecipe/$1');
    $routes->post('inventory/opname/save', '\App\Controllers\Web\Inventory::saveStockOpname');
    $routes->post('inventory/unit/save', '\App\Controllers\Web\Inventory::saveUnit');

    // Finance Web Routes
    $routes->get('finance', '\App\Controllers\Web\Finance::index');
    $routes->post('finance/save', '\App\Controllers\Web\Finance::saveExpense');
    $routes->get('finance/delete/(:any)', '\App\Controllers\Web\Finance::deleteExpense/$1');
    $routes->get('finance/profit-loss', '\App\Controllers\Web\Finance::profitLoss');

    // CRM Web Routes
    $routes->get('crm', '\App\Controllers\Web\Crm::index');
    $routes->post('crm/save', '\App\Controllers\Web\Crm::saveCustomer');
    $routes->get('crm/delete/(:any)', '\App\Controllers\Web\Crm::deleteCustomer/$1');
    $routes->post('crm/points/adjust', '\App\Controllers\Web\Crm::addPoints');
    $routes->get('crm/history/(:any)', '\App\Controllers\Web\Crm::getHistory/$1');
    $routes->get('crm/campaign', '\App\Controllers\Web\Crm::campaign');
    $routes->post('crm/campaign/generate', '\App\Controllers\Web\Crm::generateCampaign');
    $routes->post('crm/campaign/send', '\App\Controllers\Web\Crm::sendCampaign');

    // AI Co-Pilot Web & API Routes
    $routes->get('ai-copilot', '\App\Controllers\Web\AiCoPilot::index');
    $routes->post('api/v1/ai/chat', '\App\Controllers\Web\AiCoPilot::chat');

    // Employee Management Web Routes
    $routes->get('users', '\App\Controllers\Web\Users::index');
    $routes->post('users/save', '\App\Controllers\Web\Users::saveUser');
    $routes->get('users/delete/(:any)', '\App\Controllers\Web\Users::deleteUser/$1');

    // Billing & Penagihan Web Routes
    $routes->get('billing', '\App\Controllers\Web\Billing::index');
    $routes->post('billing/upgrade', '\App\Controllers\Web\Billing::upgradePlan');

    // Audit Logs Web Route
    $routes->get('audit-logs', '\App\Controllers\Web\AuditLogs::index');
});

// API V1 Group
$routes->group('api/v1', function (RouteCollection $routes) {
    // Public API Routes
    $routes->post('auth/login', '\App\Controllers\Api\V1\AuthController::login');

    // Secure API Routes (JWT Protected)
    $routes->group('', ['filter' => 'jwtAuth'], function (RouteCollection $routes) {
        // POS Endpoints
        $routes->post('pos/shift/open', '\App\Controllers\Api\V1\PosController::openShift');
        $routes->post('pos/shift/close', '\App\Controllers\Api\V1\PosController::closeShift');
        $routes->post('pos/transactions', '\App\Controllers\Api\V1\PosController::checkout');
    });
});
