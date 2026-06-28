<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index', ['filter' => 'auth']);

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->group('produk', ['filter' => 'auth'], function ($routes) { 
    $routes->get('', 'ProdukController::index');
    $routes->get('download', 'ProdukController::download');
    $routes->post('', 'ProdukController::create');
    $routes->post('edit/(:any)', 'ProdukController::edit/$1');
    $routes->get('delete/(:any)', 'ProdukController::delete/$1');
});


$routes->group('keranjang', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'TransaksiController::index');
    $routes->get('tambah/(:num)', 'TransaksiController::tambah/$1');
    $routes->get('tambahqty/(:any)', 'TransaksiController::tambahQty/$1');
    $routes->get('kurang/(:any)', 'TransaksiController::kurang/$1');
    $routes->get('hapus/(:any)', 'TransaksiController::hapus/$1');
    $routes->get('kosongkan', 'TransaksiController::kosongkan');
    $routes->post('checkout', 'TransaksiController::checkout');
});

// Riwayat pesanan untuk user sendiri
$routes->group('riwayat', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'RiwayatController::index');
    $routes->get('detail/(:num)', 'RiwayatController::detail/$1');
});

// Manajemen pesanan untuk admin
$routes->group('pesanan', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'PesananController::index');
    $routes->get('detail/(:num)', 'PesananController::detail/$1');
    $routes->get('status/(:num)/(:num)', 'PesananController::updateStatus/$1/$2');
});

// Profile admin
$routes->group('profile', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'ProfileController::index');
    $routes->post('update', 'ProfileController::update');
});
