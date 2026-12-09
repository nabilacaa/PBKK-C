<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');            // mengarahkan ke beranda sesuai peran
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// Admin akademik
$routes->group('admin', ['filter' => 'role:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'matakuliah' => 'Matakuliah', 'kelas' => 'Kelas'] as $url => $c) {
        $routes->get($url, "{$c}::index");
        $routes->get("{$url}/tambah", "{$c}::new");
        $routes->post($url, "{$c}::create");
        $routes->get("{$url}/(:num)/ubah", "{$c}::edit/$1");
        $routes->post("{$url}/(:num)", "{$c}::update/$1");
        $routes->post("{$url}/(:num)/hapus", "{$c}::delete/$1");
    }
    $routes->post('mahasiswa/(:num)/reset-password', 'Mahasiswa::resetPassword/$1');
});

// Dosen
$routes->group('dosen', ['filter' => 'role:dosen', 'namespace' => 'App\Controllers\Dosen'], static function ($routes) {
    $routes->get('/', 'Kelas::index');
    $routes->get('kelas/(:num)/nilai', 'Kelas::nilai/$1');
    $routes->post('kelas/(:num)/nilai', 'Kelas::simpanNilai/$1');
});

// Mahasiswa
$routes->group('mahasiswa', ['filter' => 'role:mahasiswa', 'namespace' => 'App\Controllers\Mahasiswa'], static function ($routes) {
    $routes->get('/', 'Krs::index');
    $routes->get('krs', 'Krs::index');
    $routes->post('krs/ambil', 'Krs::ambil');
    $routes->post('krs/(:num)/batal', 'Krs::batal/$1');
    $routes->get('krs/cetak', 'Krs::cetak');
    $routes->get('jadwal', 'Jadwal::index');
    $routes->get('khs', 'Khs::index');
    $routes->get('transkrip', 'Khs::transkrip');
});
