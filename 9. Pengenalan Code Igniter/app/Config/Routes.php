<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'Store::index');
$routes->get('produk/(:num)', 'Store::detail/$1');
$routes->get('keranjang', 'Store::cart');
$routes->post('keranjang/tambah/(:num)', 'Store::add/$1');
$routes->post('keranjang/ubah/(:num)', 'Store::update/$1');
$routes->post('keranjang/hapus/(:num)', 'Store::remove/$1');
$routes->get('checkout', 'Store::checkout');
$routes->post('checkout', 'Store::placeOrder');
$routes->get('pesanan/(:segment)', 'Store::receipt/$1');
