<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Matakuliah extends BaseController
{
    private MatakuliahModel $model;

    public function __construct()
    {
        $this->model = new MatakuliahModel();
    }

    public function index()
    {
        return view('admin/matakuliah/index', ['title' => 'Mata Kuliah', 'mk' => $this->model->orderBy('semester')->orderBy('kode')->findAll()]);
    }

    public function new()
    {
        return view('admin/matakuliah/form', ['title' => 'Tambah Mata Kuliah', 'mk' => null]);
    }

    public function create()
    {
        $data = $this->input();
        if (! $this->validateData($data, $this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->insert($data);

        return redirect()->to('admin/matakuliah')->with('success', "Mata kuliah {$data['nama']} ditambahkan.");
    }

    public function edit(int $id)
    {
        return view('admin/matakuliah/form', ['title' => 'Ubah Mata Kuliah', 'mk' => $this->cari($id)]);
    }

    public function update(int $id)
    {
        $this->cari($id);
        $data = $this->input();
        if (! $this->validateData($data, $this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, $data);

        return redirect()->to('admin/matakuliah')->with('success', "Mata kuliah {$data['nama']} diperbarui.");
    }

    public function delete(int $id)
    {
        $mk = $this->cari($id);

        if (db_connect()->table('kelas')->where('matakuliah_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', "{$mk['nama']} sudah dipakai di kelas sehingga tidak bisa dihapus.");
        }
        $this->model->delete($id);

        return redirect()->to('admin/matakuliah')->with('success', "{$mk['nama']} dihapus.");
    }

    private function input(): array
    {
        $d         = $this->request->getPost(['kode', 'nama', 'sks', 'semester']);
        $d['kode'] = strtoupper(trim((string) $d['kode']));

        return $d;
    }

    private function aturan(?int $id = null): array
    {
        $r                   = $this->model->getValidationRules();
        $r['kode']['rules'] .= '|is_unique[matakuliah.kode,id,' . ($id ?? 0) . ']';

        return $r;
    }

    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
    }
}
