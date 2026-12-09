<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Semua URL ShopEase. Auto routing mati, jadi alamat yang tidak terdaftar menghasilkan 404.
 *
 * Filter:
 *   guest                 hanya untuk tamu (login, register)
 *   auth                  wajib login
 *   auth:<peran>[,...]    wajib login dengan salah satu peran
 *
 * @var RouteCollection $routes
 */

// Etalase publik (produk dibaca dari database sejak Pertemuan 12)
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('about', 'HomeController::about', ['as' => 'about']);
$routes->get('contact', 'ContactController::index', ['as' => 'contact']);
$routes->post('contact', 'ContactController::send', ['as' => 'contact.send']);
$routes->get('produk', 'ProdukController::index', ['as' => 'produk']);
$routes->get('produk/(:segment)', 'ProdukController::detail/$1', ['as' => 'produk.detail']);

// Autentikasi (Pertemuan 11)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('register', 'AuthController::register', ['as' => 'register']);
    $routes->post('register', 'AuthController::store');
    $routes->get('login', 'AuthController::login', ['as' => 'login']);
    $routes->post('login', 'AuthController::authenticate');
});
$routes->post('logout', 'AuthController::logout', ['as' => 'logout', 'filter' => 'auth']);

$routes->group('profil', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'ProfilController::index', ['as' => 'profil']);
    $routes->post('/', 'ProfilController::update');
    $routes->post('password', 'ProfilController::password');
});

// Dashboard Product: halaman awal admin dan operator
$routes->get('admin', 'Panel\DashboardController::index', ['as' => 'admin', 'filter' => 'auth:admin']);
$routes->get('operator', 'Panel\DashboardController::index', ['as' => 'operator', 'filter' => 'auth:operator']);

// Kelola pengguna: hanya admin
$routes->group('admin/users', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'UserController::index', ['as' => 'admin.users']);
    $routes->post('(:num)/peran', 'UserController::ubahPeran/$1');
});

// Product Management: admin dan operator
$routes->group('admin', ['filter' => 'auth:admin,operator', 'namespace' => 'App\Controllers\Panel'], static function ($routes) {
    $routes->get('products', 'ProductController::index', ['as' => 'admin.products']);
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products', 'ProductController::store');
    $routes->get('products/(:num)', 'ProductController::show/$1');
    $routes->get('products/(:num)/edit', 'ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'ProductController::update/$1');

    $routes->post('images/(:num)/primary', 'ImageController::primary/$1');
    $routes->post('images/(:num)/delete', 'ImageController::delete/$1');

    $routes->get('categories', 'CategoryController::index', ['as' => 'admin.categories']);
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories', 'CategoryController::store');
    $routes->get('categories/(:num)/edit', 'CategoryController::edit/$1');
    $routes->post('categories/(:num)/update', 'CategoryController::update/$1');

    $routes->get('inventory', 'InventoryController::index', ['as' => 'admin.inventory']);
    $routes->post('inventory/(:num)', 'InventoryController::adjust/$1');
});

// Menghapus produk dan kategori: hanya admin. Operator ditolak oleh server walaupun mengirim POST sendiri.
$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Panel'], static function ($routes) {
    $routes->post('products/(:num)/delete', 'ProductController::delete/$1');
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');
});
