<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'EventController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');
$routes->get('posters/(:segment)', 'EventController::poster/$1');
$routes->get('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('webhooks/payment', 'PaymentController::webhook');
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('dashboard', 'ManageController::dashboard');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile', 'AuthController::updateProfile');
});
$routes->group('customer', ['filter' => 'auth:customer,admin,organizer'], static function ($routes) {
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->post('bookings/(:segment)/payment', 'BookingController::proof/$1');
    $routes->get('tickets', 'TicketController::index');
    $routes->get('tickets/(:segment)/qr', 'TicketController::image/$1');
    $routes->get('tickets/(:segment)/pdf', 'TicketController::pdf/$1');
});
$routes->group('manage', ['filter' => 'auth:admin,organizer'], static function ($routes) {
    $routes->get('events', 'ManageController::events');
    $routes->get('events/new', 'ManageController::eventForm');
    $routes->get('events/(:num)/edit', 'ManageController::eventForm/$1');
    $routes->post('events', 'ManageController::saveEvent');
    $routes->post('events/(:num)', 'ManageController::saveEvent/$1');
    $routes->post('events/(:num)/archive', 'ManageController::archive/$1');
    $routes->post('events/(:num)/tickets', 'ManageController::saveTicket/$1');
    $routes->post('events/(:num)/tickets/(:num)', 'ManageController::saveTicket/$1/$2');
    $routes->get('payments', 'ManageController::payments');
    $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1');
    $routes->get('reports', 'ReportController::index');
});
$routes->group('manage', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('users', 'ManageController::users');
    $routes->post('users', 'ManageController::saveUser');
    $routes->post('users/(:num)', 'ManageController::saveUser/$1');
    $routes->get('categories', 'ManageController::categories');
    $routes->post('categories', 'ManageController::saveCategory');
    $routes->post('categories/(:num)', 'ManageController::saveCategory/$1');
});
$routes->group('officer', ['filter' => 'auth:admin,organizer,officer'], static function ($routes) {
    $routes->get('check-in', 'ManageController::checkin');
    $routes->post('check-in', 'ManageController::processCheckin');
});
