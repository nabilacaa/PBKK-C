<?php

/**
 * Helper katalog: slug unik, URL gambar produk, label status dan stok.
 */

use CodeIgniter\Model;

if (! function_exists('slug_unik')) {
    /**
     * "Kaos Polos" => "kaos-polos"; bila sudah dipakai baris lain => "kaos-polos-2", "kaos-polos-3", dst.
     */
    function slug_unik(Model $model, string $nama, ?int $kecualiId = null): string
    {
        helper('url');
        $dasar = url_title($nama, '-', true) ?: 'item';
        $slug  = $dasar;
        $urut  = 2;

        while (true) {
            $builder = db_connect()->table($model->table)->where('slug', $slug);
            if ($kecualiId !== null) {
                $builder->where($model->primaryKey . ' !=', $kecualiId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $dasar . '-' . $urut++;
        }
    }
}

if (! function_exists('gambar_produk')) {
    /**
     * URL gambar produk, atau null bila produk belum punya gambar.
     */
    function gambar_produk(?string $file): ?string
    {
        return $file ? base_url('uploads/products/' . $file) : null;
    }
}

if (! function_exists('label_status')) {
    function label_status(string $status): string
    {
        return $status === 'tersedia' ? 'Tersedia' : 'Tidak tersedia';
    }
}

if (! function_exists('kelas_stok')) {
    /**
     * Kelas warna untuk angka stok: habis (0), rendah (1–5), aman.
     */
    function kelas_stok(int $stok): string
    {
        return match (true) {
            $stok === 0 => 'stok-habis',
            $stok <= \App\Models\ProductModel::BATAS_STOK_RENDAH => 'stok-rendah',
            default => 'stok-aman',
        };
    }
}

if (! function_exists('ikon_kategori')) {
    function ikon_kategori(?string $slug): string
    {
        return config('Toko')->ikonKategori[$slug] ?? 'bi-tag';
    }
}
