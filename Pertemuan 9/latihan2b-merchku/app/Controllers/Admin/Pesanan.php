<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $model  = new PesananModel();
        $model->select('pesanan.*, u.nama AS pelanggan')->join('users u', 'u.id = pesanan.user_id');
        if (isset(PesananModel::LABEL[$status])) {
            $model->where('pesanan.status', $status);
        }

        return view('admin/pesanan/index', [
            'title'   => 'Pesanan',
            'pesanan' => $model->orderBy('pesanan.created_at', 'DESC')->paginate(10),
            'pager'   => $model->pager,
            'status'  => $status,
        ]);
    }

    public function detail(int $id)
    {
        $model = new PesananModel();
        $p     = $model->select('pesanan.*, u.nama AS pelanggan, u.email')->join('users u', 'u.id = pesanan.user_id')->where('pesanan.id', $id)->first()
            ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');

        return view('admin/pesanan/detail', [
            'title' => 'Pesanan ' . $p['kode'],
            'p'     => $p,
            'items' => $model->items($id),
            // panel Tindakan hanya menampilkan langkah yang diizinkan dari status saat ini
            'boleh' => PesananModel::ALUR[$p['status']],
        ]);
    }

    public function ubahStatus(int $id)
    {
        $baru = (string) $this->request->getPost('status');

        try {
            (new PesananModel())->ubahStatus($id, $baru, ['resi' => trim((string) $this->request->getPost('resi'))]);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to("admin/pesanan/{$id}")->with('success', 'Status pesanan menjadi ' . PesananModel::LABEL[$baru] . '.');
    }
}
