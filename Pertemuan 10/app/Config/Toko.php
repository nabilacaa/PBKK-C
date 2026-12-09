<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Identitas toko dan data produk ShopEase.
 *
 * Model belum dipakai pada praktikum ini, jadi data produk ditulis di sini.
 * Controller dan view membacanya lewat config('Toko') atau helper toko().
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
     * Kategori produk: slug => [nama, ikon Bootstrap Icons].
     *
     * @var array<string, array{0: string, 1: string}>
     */
    public array $kategori = [
        'elektronik' => ['Elektronik', 'bi-cpu'],
        'fashion'    => ['Fashion', 'bi-bag-heart'],
        'aksesoris'  => ['Aksesoris', 'bi-watch'],
        'rumah'      => ['Rumah', 'bi-house-heart'],
    ];

    /**
     * Daftar produk. Kunci 'unggulan' menentukan produk yang tampil di Home.
     *
     * @var list<array<string, mixed>>
     */
    public array $produk = [
        [
            'slug' => 'headphone-nirkabel', 'nama' => 'Headphone Nirkabel', 'kategori' => 'elektronik',
            'harga' => 299000, 'stok' => 14, 'ikon' => 'bi-headphones', 'warna' => 'terra', 'unggulan' => true,
            'deskripsi' => 'Headphone Bluetooth 5.3 dengan peredam bising aktif dan baterai hingga 30 jam.',
        ],
        [
            'slug' => 'sneakers-kanvas', 'nama' => 'Sneakers Kanvas', 'kategori' => 'fashion',
            'harga' => 350000, 'stok' => 8, 'ikon' => 'bi-bag', 'warna' => 'sage', 'unggulan' => true,
            'deskripsi' => 'Sepatu kanvas ringan dengan sol karet anti-slip, nyaman dipakai seharian.',
        ],
        [
            'slug' => 'jam-tangan-pintar', 'nama' => 'Jam Tangan Pintar', 'kategori' => 'aksesoris',
            'harga' => 450000, 'stok' => 5, 'ikon' => 'bi-smartwatch', 'warna' => 'mustard', 'unggulan' => true,
            'deskripsi' => 'Pemantau detak jantung, langkah, dan tidur dengan layar AMOLED 1,4 inci.',
        ],
        [
            'slug' => 'speaker-bluetooth', 'nama' => 'Speaker Bluetooth', 'kategori' => 'elektronik',
            'harga' => 275000, 'stok' => 0, 'ikon' => 'bi-speaker', 'warna' => 'kopi', 'unggulan' => true,
            'deskripsi' => 'Speaker portabel tahan cipratan air (IPX5) dengan suara bas yang tebal.',
        ],
        [
            'slug' => 'totebag-linen', 'nama' => 'Totebag Linen', 'kategori' => 'fashion',
            'harga' => 89000, 'stok' => 30, 'ikon' => 'bi-handbag', 'warna' => 'sage', 'unggulan' => false,
            'deskripsi' => 'Totebag linen tebal dengan kantong dalam berritsleting, muat laptop 14 inci.',
        ],
        [
            'slug' => 'kacamata-hitam', 'nama' => 'Kacamata Hitam', 'kategori' => 'aksesoris',
            'harga' => 129000, 'stok' => 12, 'ikon' => 'bi-sunglasses', 'warna' => 'kopi', 'unggulan' => false,
            'deskripsi' => 'Lensa terpolarisasi UV400 dengan bingkai ringan yang tidak mudah patah.',
        ],
        [
            'slug' => 'lampu-meja-led', 'nama' => 'Lampu Meja LED', 'kategori' => 'rumah',
            'harga' => 159000, 'stok' => 9, 'ikon' => 'bi-lamp', 'warna' => 'mustard', 'unggulan' => false,
            'deskripsi' => 'Tiga tingkat kecerahan dan tiga suhu warna, diisi daya lewat USB-C.',
        ],
        [
            'slug' => 'tumbler-stainless', 'nama' => 'Tumbler Stainless', 'kategori' => 'rumah',
            'harga' => 99000, 'stok' => 21, 'ikon' => 'bi-cup-hot', 'warna' => 'terra', 'unggulan' => false,
            'deskripsi' => 'Menjaga minuman tetap panas 12 jam atau dingin 24 jam, kapasitas 500 ml.',
        ],
    ];
}
