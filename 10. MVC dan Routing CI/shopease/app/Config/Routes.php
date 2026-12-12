<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'HomeController::index');
$routes->get('kategori/(:segment)', 'HomeController::category/$1');
$routes->get('tentang', 'PageController::about');
