<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    public function index()
    {
        return view('admin/kategori/index', ['title' => 'Kategori', 'kategori' => (new KategoriModel())->denganJumlah()]);
    }

    public function create()
    {
        return $this->simpan(null);
    }

    public function update(int $id)
    {
        return $this->simpan($id);
    }

    public function delete(int $id)
    {
        if (db_connect()->table('produk')->where('kategori_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Kategori yang masih berisi produk tidak bisa dihapus.');
        }
        (new KategoriModel())->delete($id);

        return redirect()->to('admin/kategori')->with('success', 'Kategori dihapus.');
    }

    private function simpan(?int $id)
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $data = ['nama' => $nama, 'slug' => url_title($nama, '-', true)];

        $rules = ['nama' => ['label' => 'Nama kategori', 'rules' => 'required|max_length[50]|is_unique[kategori.nama,id,' . ($id ?? 0) . ']']];
        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('nama'));
        }

        $id ? (new KategoriModel())->update($id, $data) : (new KategoriModel())->insert($data);

        return redirect()->to('admin/kategori')->with('success', "Kategori {$nama} disimpan.");
    }
}
