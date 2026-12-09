<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman toko (tanpa login)
$routes->get('/', 'Toko::index');
$routes->get('produk', 'Toko::katalog');
$routes->get('produk/(:segment)', 'Toko::detail/$1');

// Keranjang di session (tanpa login)
$routes->get('keranjang', 'Keranjang::index');
$routes->post('keranjang/tambah', 'Keranjang::tambah');
$routes->post('keranjang/ubah', 'Keranjang::ubah');
$routes->post('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');

// Akun
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('daftar', 'Auth::daftar');
$routes->post('daftar', 'Auth::simpanDaftar');
$routes->get('logout', 'Auth::logout');

// Pelanggan: checkout wajib login. Pengunjung yang belum login diarahkan ke
// halaman login, lalu dikembalikan ke checkout setelah berhasil masuk.
$routes->group('', ['filter' => 'role:pelanggan'], static function ($routes) {
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::proses');
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:segment)', 'Pesanan::detail/$1');
    $routes->post('pesanan/(:segment)/bukti', 'Pesanan::unggahBukti/$1');
    $routes->post('pesanan/(:segment)/batal', 'Pesanan::batal/$1');
});

// Admin
$routes->group('admin', ['filter' => 'role:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    $routes->get('kategori', 'Kategori::index');
    $routes->post('kategori', 'Kategori::create');
    $routes->post('kategori/(:num)', 'Kategori::update/$1');
    $routes->post('kategori/(:num)/hapus', 'Kategori::delete/$1');

    $routes->get('produk', 'Produk::index');
    $routes->get('produk/tambah', 'Produk::new');
    $routes->post('produk', 'Produk::create');
    $routes->get('produk/(:num)/ubah', 'Produk::edit/$1');
    $routes->post('produk/(:num)', 'Produk::update/$1');
    $routes->post('produk/(:num)/hapus', 'Produk::delete/$1');

    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->post('pesanan/(:num)/status', 'Pesanan::ubahStatus/$1');

    $routes->get('pelanggan', 'Pelanggan::index');
});
