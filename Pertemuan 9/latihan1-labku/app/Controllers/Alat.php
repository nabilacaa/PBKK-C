<?php

namespace App\Controllers;

use App\Models\AlatModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Katalog alat untuk pengunjung (tanpa login). */
class Alat extends BaseController
{
    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = (string) $this->request->getGet('kategori');
        $model    = new AlatModel();

        return view('alat/katalog', [
            'title'    => 'Katalog Alat',
            'alat'     => $model->cari($q, $kategori)->orderBy('kode')->paginate(9),
            'pager'    => $model->pager,
            'q'        => $q,
            'kategori' => $kategori,
        ]);
    }

    public function detail(string $slug)
    {
        $alat = (new AlatModel())->where('slug', $slug)->first();

        if (! $alat) {
            throw PageNotFoundException::forPageNotFound('Alat dengan alamat tersebut tidak ditemukan.');
        }

        return view('alat/detail', ['title' => $alat['nama'], 'alat' => $alat]);
    }
}
