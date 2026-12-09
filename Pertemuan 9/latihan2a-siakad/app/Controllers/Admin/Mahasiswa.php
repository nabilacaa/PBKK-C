<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    private MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));

        return view('admin/mahasiswa/index', ['title' => 'Data Mahasiswa', 'mahasiswa' => $this->model->daftar($q), 'q' => $q]);
    }

    public function new()
    {
        return view('admin/mahasiswa/form', ['title' => 'Tambah Mahasiswa', 'm' => null, 'dosen' => (new DosenModel())->orderBy('nama')->findAll()]);
    }

    public function create()
    {
        $data = $this->input();
        if (! $this->validateData($data, $this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Akun login dan data mahasiswa dibuat dalam satu transaksi:
        // bila salah satu gagal, keduanya dibatalkan.
        $db = db_connect();
        $db->transStart();
        $userId = (new UserModel())->insert([
            'username' => $data['nrp'],
            'password' => $data['nrp'],     // password awal = NRP, di-hash oleh UserModel
            'nama'     => $data['nama'],
            'role'     => 'mahasiswa',
        ]);
        $this->model->insert($data + ['user_id' => $userId]);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal disimpan.');
        }

        return redirect()->to('admin/mahasiswa')->with('success', "Mahasiswa {$data['nama']} ditambahkan. Login: {$data['nrp']} / {$data['nrp']}.");
    }

    public function edit(int $id)
    {
        return view('admin/mahasiswa/form', ['title' => 'Ubah Mahasiswa', 'm' => $this->cari($id), 'dosen' => (new DosenModel())->orderBy('nama')->findAll()]);
    }

    public function update(int $id)
    {
        $lama = $this->cari($id);
        $data = $this->input();
        if (! $this->validateData($data, $this->aturan($lama))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transStart();
        $this->model->update($id, $data);
        (new UserModel())->update($lama['user_id'], ['username' => $data['nrp'], 'nama' => $data['nama']]);
        $db->transComplete();

        return redirect()->to('admin/mahasiswa')->with('success', "Data {$data['nama']} diperbarui.");
    }

    public function delete(int $id)
    {
        $m = $this->cari($id);

        if (db_connect()->table('krs')->where('mahasiswa_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', "{$m['nama']} sudah memiliki KRS sehingga tidak bisa dihapus.");
        }

        (new UserModel())->delete($m['user_id']);  // baris mahasiswa ikut terhapus (ON DELETE CASCADE)

        return redirect()->to('admin/mahasiswa')->with('success', "{$m['nama']} dihapus.");
    }

    public function resetPassword(int $id)
    {
        $m = $this->cari($id);
        (new UserModel())->update($m['user_id'], ['password' => $m['nrp']]);

        return redirect()->back()->with('success', "Password {$m['nama']} dikembalikan menjadi NRP.");
    }

    private function input(): array
    {
        $d                  = $this->request->getPost(['nrp', 'nama', 'prodi', 'angkatan', 'dosen_wali_id']);
        $d['nrp']           = trim((string) $d['nrp']);
        $d['dosen_wali_id'] = $d['dosen_wali_id'] ?: null;

        return $d;
    }

    private function aturan(?array $lama = null): array
    {
        $r                  = $this->model->getValidationRules();
        $r['nrp']['rules'] .= '|is_unique[mahasiswa.nrp,id,' . ($lama['id'] ?? 0) . ']'
            . '|is_unique[users.username,id,' . ($lama['user_id'] ?? 0) . ']';

        return $r;
    }

    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Mahasiswa tidak ditemukan.');
    }
}
