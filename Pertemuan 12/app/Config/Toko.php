<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Identitas toko ShopEase.
 * Sejak Pertemuan 12, kategori dan produk disimpan di database (tabel categories dan products).
 */
class Toko extends BaseConfig
{
    public string $nama    = 'ShopEase';
    public string $slogan  = 'Belanja online mudah, aman, dan nyaman.';
    public string $email   = 'halo@shopease.test';
    public string $telepon = '(031) 599 1150';
    public string $wa      = '0812 3456 1150';
    public string $alamat  = 'Jl. Teknik Kimia, Keputih, Sukolilo, Surabaya 60111';
    public string $jam     = 'Senin–Sabtu, 08.00–20.00 WIB';

    /**
     * Ikon Bootstrap Icons per slug kategori (hanya tampilan). Kategori baru tanpa ikon memakai 'bi-tag'.
     *
     * @var array<string, string>
     */
    public array $ikonKategori = [
        'elektronik' => 'bi-cpu',
        'fashion'    => 'bi-bag-heart',
        'aksesoris'  => 'bi-watch',
        'rumah'      => 'bi-house-heart',
    ];
}
