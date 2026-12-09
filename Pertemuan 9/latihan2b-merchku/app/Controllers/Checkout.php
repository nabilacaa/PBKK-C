<?php

namespace App\Controllers;

use App\Libraries\Keranjang;
use App\Models\PesananModel;
use App\Models\UserModel;

class Checkout extends BaseController
{
    public function index()
    {
        $k = (new Keranjang())->rincian();
        if ($k['items'] === []) {
            return redirect()->to('keranjang')->with('error', 'Keranjang masih kosong.');
        }

        return view('toko/checkout', [
            'title' => 'Checkout',
            'k'     => $k,
            'akun'  => (new UserModel())->find(user('id')),
        ]);
    }

    public function proses()
    {
        $cart = new Keranjang();
        $k    = $cart->rincian();

        if ($k['items'] === []) {
            return redirect()->to('keranjang')->with('error', 'Keranjang masih kosong.');
        }
        // Bila harga/stok berubah sejak halaman checkout dibuka, pembeli diminta memeriksa ulang
        if ($k['catatan'] !== []) {
            return redirect()->to('checkout')->with('error', implode(' ', $k['catatan']));
        }
        if ((int) $this->request->getPost('total_dilihat') !== $k['total']) {
            return redirect()->to('checkout')->with('error', 'Total belanja berubah. Periksa kembali pesanan Anda.');
        }

        $data  = $this->request->getPost(['nama_penerima', 'telepon', 'alamat', 'metode_bayar', 'catatan']);
        $rules = [
            'nama_penerima' => ['label' => 'Nama penerima', 'rules' => 'required|max_length[100]'],
            'telepon'       => ['label' => 'Nomor HP', 'rules' => 'required|regex_match[/^08\d{8,11}$/]'],
            'alamat'        => ['label' => 'Alamat', 'rules' => 'required|min_length[10]'],
            'metode_bayar'  => ['label' => 'Metode pembayaran', 'rules' => 'required|in_list[transfer,ewallet]'],
            'catatan'       => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[255]'],
        ];
        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $model = new PesananModel();
            $id    = $model->buatDariKeranjang((int) user('id'), $data, $k);
        } catch (\RuntimeException $e) {
            return redirect()->to('keranjang')->with('error', 'Checkout gagal: ' . $e->getMessage());
        }

        $cart->kosongkan();
        $kode = $model->find($id)['kode'];

        return redirect()->to('pesanan/' . $kode)->with('success', 'Pesanan dibuat. Silakan lakukan pembayaran dan unggah buktinya.');
    }
}
