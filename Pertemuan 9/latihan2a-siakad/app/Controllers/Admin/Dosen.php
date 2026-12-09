<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Dosen extends BaseController
{
    private DosenModel $model;

    public function __construct()
    {
        $this->model = new DosenModel();
    }

    public function index()
    {
        return view('admin/dosen/index', ['title' => 'Data Dosen', 'dosen' => $this->model->denganJumlahKelas(akademik('periodeAktif'))]);
    }

    public function new()
    {
        return view('admin/dosen/form', ['title' => 'Tambah Dosen', 'd' => null]);
    }

    public function create()
    {
        $data = $this->request->getPost(['nidn', 'nama', 'email']);
        if (! $this->validateData($data, $this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transStart();
        $userId = (new UserModel())->insert(['username' => $data['nidn'], 'password' => $data['nidn'], 'nama' => $data['nama'], 'role' => 'dosen']);
        $this->model->insert($data + ['user_id' => $userId]);
        $db->transComplete();

        return redirect()->to('admin/dosen')->with('success', "Dosen {$data['nama']} ditambahkan. Login: {$data['nidn']} / {$data['nidn']}.");
    }

    public function edit(int $id)
    {
        return view('admin/dosen/form', ['title' => 'Ubah Dosen', 'd' => $this->cari($id)]);
    }

    public function update(int $id)
    {
        $lama = $this->cari($id);
        $data = $this->request->getPost(['nidn', 'nama', 'email']);
        if (! $this->validateData($data, $this->aturan($lama))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transStart();
        $this->model->update($id, $data);
        (new UserModel())->update($lama['user_id'], ['username' => $data['nidn'], 'nama' => $data['nama']]);
        $db->transComplete();

        return redirect()->to('admin/dosen')->with('success', "Data {$data['nama']} diperbarui.");
    }

    public function delete(int $id)
    {
        $d = $this->cari($id);

        if (db_connect()->table('kelas')->where('dosen_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', "{$d['nama']} masih mengampu kelas sehingga tidak bisa dihapus.");
        }

        (new UserModel())->delete($d['user_id']);

        return redirect()->to('admin/dosen')->with('success', "{$d['nama']} dihapus.");
    }

    private function aturan(?array $lama = null): array
    {
        $r                   = $this->model->getValidationRules();
        $r['nidn']['rules'] .= '|is_unique[dosen.nidn,id,' . ($lama['id'] ?? 0) . ']'
            . '|is_unique[users.username,id,' . ($lama['user_id'] ?? 0) . ']';

        return $r;
    }

    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Dosen tidak ditemukan.');
    }
}
