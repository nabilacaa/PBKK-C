<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/** Pengaturan toko yang dipakai di banyak tempat. */
class Toko extends BaseConfig
{
    public string $nama    = 'MerchKu';
    public string $tagline = 'Merchandise kampus, langsung dari mahasiswa';

    /** Ongkos kirim tetap, gratis bila subtotal mencapai batas. */
    public int $ongkir       = 15000;
    public int $gratisOngkir = 300000;

    /** Stok di bawah atau sama dengan angka ini ditandai "menipis" di dashboard. */
    public int $stokMenipis = 5;

    /** Rekening tujuan transfer (fiktif, untuk latihan). */
    public array $rekening = [
        ['bank' => 'Bank Contoh', 'nomor' => '000-111-2222', 'atas_nama' => 'MerchKu'],
    ];

    public array $metodeBayar = ['transfer' => 'Transfer bank', 'ewallet' => 'E-wallet'];
}
