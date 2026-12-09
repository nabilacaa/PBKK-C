<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Toko extends BaseController
{
    public function index()
    {
        return view('toko/home', [
            'title'    => 'Beranda',
            'kategori' => (new KategoriModel())->denganJumlah(),
            'terbaru'  => (new ProdukModel())->katalog(null, null, 'terbaru')->findAll(8),
        ]);
    }

    public function katalog()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = (string) $this->request->getGet('kategori');
        $urut     = (string) ($this->request->getGet('urut') ?: 'terbaru');
        $model    = new ProdukModel();

        return view('toko/katalog', [
            'title'      => 'Katalog',
            'produk'     => $model->katalog($q, $kategori, $urut)->paginate(8),
            'pager'      => $model->pager,
            'daftarKat'  => (new KategoriModel())->denganJumlah(),
            'q'          => $q,
            'kategori'   => $kategori,
            'urut'       => $urut,
        ]);
    }

    public function detail(string $slug)
    {
        $model  = new ProdukModel();
        $produk = $model->katalog(null, null, 'terbaru')->where('produk.slug', $slug)->first();

        if (! $produk) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('toko/detail', [
            'title'  => $produk['nama'],
            'p'      => $produk,
            'serupa' => $model->katalog(null, $produk['kategori_slug'], 'terbaru')->where('produk.id !=', $produk['id'])->findAll(4),
        ]);
    }
}
