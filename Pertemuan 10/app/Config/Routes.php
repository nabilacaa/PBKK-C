<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Semua URL ShopEase didaftarkan di sini, satu baris per alamat.
 * Auto routing mati (app/Config/Routing.php), jadi alamat yang tidak
 * terdaftar, misalnya /HomeController/index, langsung menghasilkan 404.
 *
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('about', 'HomeController::about', ['as' => 'about']);

$routes->get('contact', 'ContactController::index', ['as' => 'contact']);
$routes->post('contact', 'ContactController::send', ['as' => 'contact.send']);

$routes->get('produk', 'ProdukController::index', ['as' => 'produk']);
$routes->get('produk/(:segment)', 'ProdukController::detail/$1', ['as' => 'produk.detail']);
