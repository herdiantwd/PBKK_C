<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', static fn () => redirect()->to('/login'));
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('akun', 'AccountController::index', ['filter' => 'auth']);
$routes->get('admin', 'AccountController::workspace/admin', ['filter' => 'auth:admin']);
$routes->get('operator', 'AccountController::workspace/operator', ['filter' => 'auth:operator']);
