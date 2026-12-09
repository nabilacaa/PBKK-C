<?php

namespace App\Controllers;

use App\Exceptions\AksesDitolakException;
use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Pesanan milik pelanggan yang sedang login. */
class Pesanan extends BaseController
{
    private PesananModel $model;

    public function __construct()
    {
        $this->model = new PesananModel();
    }

    public function index()
    {
        return view('pesanan/index', [
            'title'   => 'Pesanan Saya',
            'pesanan' => $this->model->where('user_id', user('id'))->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function detail(string $kode)
    {
        $p = $this->milikSaya($kode);

        return view('pesanan/detail', ['title' => 'Pesanan ' . $p['kode'], 'p' => $p, 'items' => $this->model->items((int) $p['id'])]);
    }

    public function unggahBukti(string $kode)
    {
        $p = $this->milikSaya($kode);

        if ($p['status'] !== 'baru') {
            return redirect()->back()->with('error', 'Bukti hanya bisa diunggah selama pesanan menunggu pembayaran.');
        }

        $rules = ['bukti' => ['label' => 'Bukti transfer', 'rules' => 'uploaded[bukti]|is_image[bukti]|mime_in[bukti,image/jpg,image/jpeg,image/png]|ext_in[bukti,jpg,jpeg,png]|max_size[bukti,2048]']];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('bukti');
        $nama = $file->getRandomName();
        $file->move(FCPATH . 'uploads/bukti', $nama);

        if ($p['bukti_bayar'] && is_file(FCPATH . 'uploads/bukti/' . $p['bukti_bayar'])) {
            unlink(FCPATH . 'uploads/bukti/' . $p['bukti_bayar']);
        }
        $this->model->update($p['id'], ['bukti_bayar' => $nama]);

        return redirect()->back()->with('success', 'Bukti transfer terkirim. Admin akan memeriksanya.');
    }

    public function batal(string $kode)
    {
        $p = $this->milikSaya($kode);

        // Pelanggan hanya bisa membatalkan selama pesanan masih menunggu pembayaran
        if ($p['status'] !== 'baru') {
            return redirect()->back()->with('error', 'Pesanan yang sudah dibayar hanya bisa dibatalkan oleh admin.');
        }

        try {
            $this->model->ubahStatus((int) $p['id'], 'dibatalkan');
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    /** Pelanggan hanya bisa membuka pesanannya sendiri. */
    private function milikSaya(string $kode): array
    {
        $p = $this->model->where('kode', $kode)->first();

        if (! $p) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }
        if ((int) $p['user_id'] !== (int) user('id')) {
            throw new AksesDitolakException('Pesanan ini milik pelanggan lain.');
        }

        return $p;
    }
}
