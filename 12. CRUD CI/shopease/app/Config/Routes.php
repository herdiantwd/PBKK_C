<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'HomeController::index');
$routes->get('kategori/(:segment)', 'HomeController::category/$1');
$routes->get('tentang', 'PageController::about');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('akun', 'AccountController::index', ['filter' => 'auth']);
$routes->get('admin', 'AccountController::workspace/admin', ['filter' => 'auth:admin']);
$routes->get('operator', 'AccountController::workspace/operator', ['filter' => 'auth:operator']);
$routes->group('admin/karyawan', ['filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'EmployeeController::index');
    $routes->get('tambah', 'EmployeeController::create');
    $routes->post('/', 'EmployeeController::store');
    $routes->get('(:num)', 'EmployeeController::show/$1');
    $routes->get('(:num)/ubah', 'EmployeeController::edit/$1');
    $routes->post('(:num)/ubah', 'EmployeeController::update/$1');
    $routes->get('(:num)/hapus', 'EmployeeController::confirmDelete/$1');
    $routes->post('(:num)/hapus', 'EmployeeController::delete/$1');
});
