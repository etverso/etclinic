<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('admin', 'AdminController::index', ['filter' => 'rol:admin']);
$routes->get('medicos', 'MedicoController::index', ['filter' => 'rol:admin,medico']);
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'rol:admin,medico']);
$routes->get('super', 'SuperAdminController::index', ['filter' => 'rol:superadmin']);
$routes->get('citas', 'CitasController::index', ['filter' => 'rol:admin,asistente']);
