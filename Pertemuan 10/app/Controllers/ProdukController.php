<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class ProdukController extends BaseController
{
    /**
     * Daftar produk, dengan filter kategori opsional: /produk?kategori=fashion
     */
    public function index(): string
    {
        $toko     = config('Toko');
        $kategori = (string) $this->request->getGet('kategori');

        // Kategori yang tidak dikenal diabaikan, semua produk ditampilkan.
        if (! array_key_exists($kategori, $toko->kategori)) {
            $kategori = '';
        }

        $produk = $kategori === ''
            ? $toko->produk
            : array_values(array_filter($toko->produk, static fn ($p) => $p['kategori'] === $kategori));

        $data = [
            'title'         => 'Produk | ShopEase',
            'halaman'       => 'produk',
            'kategori'      => $toko->kategori,
            'kategoriAktif' => $kategori,
            'produk'        => $produk,
        ];

        return view('frontend/produk', $data);
    }

    /**
     * Detail produk berdasarkan slug: /produk/headphone-nirkabel
     */
    public function detail(string $slug): string
    {
        $toko   = config('Toko');
        $produk = null;

        foreach ($toko->produk as $p) {
            if ($p['slug'] === $slug) {
                $produk = $p;
                break;
            }
        }

        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk dengan alamat tersebut tidak ditemukan.');
        }

        $serupa = array_values(array_filter(
            $toko->produk,
            static fn ($p) => $p['kategori'] === $produk['kategori'] && $p['slug'] !== $slug,
        ));

        $data = [
            'title'    => $produk['nama'] . ' | ShopEase',
            'halaman'  => 'produk',
            'produk'   => $produk,
            'kategori' => $toko->kategori[$produk['kategori']],
            'serupa'   => $serupa,
        ];

        return view('frontend/produk_detail', $data);
    }
}
