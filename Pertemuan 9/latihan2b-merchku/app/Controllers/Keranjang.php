<?php

namespace App\Controllers;

use App\Libraries\Keranjang as Cart;
use App\Models\ProdukModel;

class Keranjang extends BaseController
{
    private Cart $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    public function index()
    {
        return view('toko/keranjang', ['title' => 'Keranjang', 'k' => $this->cart->rincian()]);
    }

    public function tambah()
    {
        $id     = (int) $this->request->getPost('produk_id');
        $qty    = max(1, (int) $this->request->getPost('qty'));
        $produk = (new ProdukModel())->where(['id' => $id, 'aktif' => 1])->first();

        if (! $produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $sudah = $this->cart->isi()[$id] ?? 0;
        if ($produk['stok'] < 1 || $sudah + $qty > $produk['stok']) {
            return redirect()->back()->with('error', "Stok {$produk['nama']} tersisa {$produk['stok']}, dan {$sudah} sudah ada di keranjang.");
        }

        $this->cart->tambah($id, $qty);

        return redirect()->back()->with('success', "{$produk['nama']} ditambahkan ke keranjang.");
    }

    public function ubah()
    {
        foreach ((array) $this->request->getPost('qty') as $id => $qty) {
            $this->cart->ubah((int) $id, (int) $qty);
        }

        return redirect()->to('keranjang')->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->cart->ubah($id, 0);

        return redirect()->to('keranjang')->with('success', 'Produk dikeluarkan dari keranjang.');
    }
}
