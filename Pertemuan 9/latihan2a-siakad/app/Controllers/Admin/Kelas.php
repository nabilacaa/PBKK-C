<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Kelas dan jadwal: mata kuliah yang dibuka pada satu periode oleh satu dosen. */
class Kelas extends BaseController
{
    private KelasModel $model;

    public function __construct()
    {
        $this->model = new KelasModel();
    }

    public function index()
    {
        $periode = (string) ($this->request->getGet('periode') ?: akademik('periodeAktif'));

        return view('admin/kelas/index', [
            'title'   => 'Kelas dan Jadwal',
            'kelas'   => $this->model->lengkap()->where('kelas.periode', $periode)
                ->orderBy("FIELD(kelas.hari, 'Senin','Selasa','Rabu','Kamis','Jumat')", '', false)
                ->orderBy('kelas.jam_mulai')->findAll(),
            'periode' => $periode,
            'daftarPeriode' => array_column(db_connect()->table('kelas')->select('periode')->distinct()->orderBy('periode', 'DESC')->get()->getResultArray(), 'periode'),
        ]);
    }

    public function new()
    {
        return $this->form('Tambah Kelas', null);
    }

    public function create()
    {
        $data = $this->input();
        if ($r = $this->periksa($data)) {
            return $r;
        }
        $this->model->insert($data);

        return redirect()->to('admin/kelas')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return $this->form('Ubah Kelas', $this->cari($id));
    }

    public function update(int $id)
    {
        $this->cari($id);
        $data = $this->input();
        if ($r = $this->periksa($data, $id)) {
            return $r;
        }
        $this->model->update($id, $data);

        return redirect()->to('admin/kelas')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->cari($id);
        if (db_connect()->table('krs')->where('kelas_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Kelas yang sudah memiliki peserta tidak bisa dihapus.');
        }
        $this->model->delete($id);

        return redirect()->to('admin/kelas')->with('success', 'Kelas dihapus.');
    }

    /** Validasi isian, urutan jam, nama kelas unik, lalu cek jadwal bentrok dosen/ruang. */
    private function periksa(array $data, ?int $id = null)
    {
        if (! $this->validateData($data, $this->model->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($data['jam_mulai'] >= $data['jam_selesai']) {
            return redirect()->back()->withInput()->with('errors', ['jam_selesai' => 'Jam selesai harus setelah jam mulai.']);
        }

        $kembar = $this->model->where(['matakuliah_id' => $data['matakuliah_id'], 'periode' => $data['periode'], 'nama_kelas' => $data['nama_kelas']]);
        if ($id) {
            $kembar->where('id !=', $id);
        }
        if ($kembar->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('errors', ['nama_kelas' => 'Kelas dengan nama ini sudah ada untuk mata kuliah dan periode yang sama.']);
        }

        if ($pesan = $this->model->cariBentrok($data, $id)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }

        return null;
    }

    private function input(): array
    {
        $d = $this->request->getPost(['matakuliah_id', 'dosen_id', 'periode', 'nama_kelas', 'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'kuota']);
        $d['nama_kelas'] = strtoupper(trim((string) $d['nama_kelas']));
        // Jam disamakan menjadi HH:MM:SS agar perbandingan teks sama dengan nilai TIME di database
        foreach (['jam_mulai', 'jam_selesai'] as $k) {
            $d[$k] = strlen((string) $d[$k]) === 5 ? $d[$k] . ':00' : (string) $d[$k];
        }

        return $d;
    }

    private function form(string $title, ?array $kelas)
    {
        return view('admin/kelas/form', [
            'title' => $title,
            'k'     => $kelas,
            'mk'    => (new MatakuliahModel())->orderBy('kode')->findAll(),
            'dosen' => (new DosenModel())->orderBy('nama')->findAll(),
        ]);
    }

    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');
    }
}
