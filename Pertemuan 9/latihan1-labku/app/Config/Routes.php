<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman publik: bisa dibuka tanpa login
$routes->get('/', 'Pages::index');
$routes->get('about', 'Pages::about');
$routes->get('contact', 'Pages::contact');
$routes->post('contact', 'Pages::sendContact');
$routes->get('katalog', 'Alat::index');
$routes->get('alat/(:segment)', 'Alat::detail/$1');

// Login dan logout
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// Panel admin: wajib login (admin dan asisten)
$routes->group('admin', ['filter' => 'auth', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    $routes->get('alat', 'Alat::index');
    $routes->get('alat/tambah', 'Alat::new');
    $routes->post('alat', 'Alat::create');
    $routes->get('alat/(:num)/ubah', 'Alat::edit/$1');
    $routes->post('alat/(:num)', 'Alat::update/$1');
    // Hapus hanya untuk admin, diperiksa di server oleh RoleFilter
    $routes->post('alat/(:num)/hapus', 'Alat::delete/$1', ['filter' => 'role:admin']);

    $routes->get('pesan', 'Pesan::index');

    // Kelola akun pengguna hanya untuk admin
    $routes->group('users', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'User::index');
        $routes->get('tambah', 'User::new');
        $routes->post('/', 'User::create');
        $routes->post('(:num)/hapus', 'User::delete/$1');
    });
});
