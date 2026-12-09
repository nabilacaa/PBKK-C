<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** CRUD data alat di panel admin. */
class Alat extends BaseController
{
    private AlatModel $model;
    private string $folder;

    public function __construct()
    {
        $this->model  = new AlatModel();
        $this->folder = FCPATH . 'uploads/alat';
    }

    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = (string) $this->request->getGet('kategori');

        return view('admin/alat/index', [
            'title'    => 'Data Alat',
            'alat'     => $this->model->cari($q, $kategori)->orderBy('kode')->paginate(8),
            'pager'    => $this->model->pager,
            'q'        => $q,
            'kategori' => $kategori,
        ]);
    }

    public function new()
    {
        return view('admin/alat/form', ['title' => 'Tambah Alat', 'alat' => null]);
    }

    public function create()
    {
        $data = $this->ambilInput();

        // validateData() memeriksa data yang sudah dirapikan (kode diubah ke huruf besar)
        if (! $this->validateData($data, $this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data['foto'] = $this->simpanFoto();
        $this->model->insert($data);

        return redirect()->to('admin/alat')->with('success', "Alat {$data['nama']} berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        return view('admin/alat/form', ['title' => 'Ubah Alat', 'alat' => $this->cariAtau404($id)]);
    }

    public function update(int $id)
    {
        $lama = $this->cariAtau404($id);

        $data = $this->ambilInput();

        if (! $this->validateData($data, $this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoBaru = $this->simpanFoto();

        if ($fotoBaru !== null) {
            $data['foto'] = $fotoBaru;
            $this->hapusFoto($lama['foto']);   // foto lama ikut dihapus agar tidak menumpuk
        } elseif ($this->request->getPost('hapus_foto')) {
            $data['foto'] = null;
            $this->hapusFoto($lama['foto']);
        }

        $this->model->update($id, $data);

        return redirect()->to('admin/alat')->with('success', "Alat {$data['nama']} berhasil diperbarui.");
    }

    public function delete(int $id)
    {
        $alat = $this->cariAtau404($id);
        $this->model->delete($id);
        $this->hapusFoto($alat['foto']);

        return redirect()->to('admin/alat')->with('success', "Alat {$alat['nama']} berhasil dihapus.");
    }

    /** Aturan dari model, ditambah kode unik dan aturan file foto. */
    private function aturan(?int $id = null): array
    {
        $rules = $this->model->getValidationRules();
        $rules['kode']['rules'] .= '|is_unique[alat.kode,id,' . ($id ?? 0) . ']';
        $rules['foto'] = [
            'label' => 'Foto',
            'rules' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|ext_in[foto,jpg,jpeg,png]|max_size[foto,2048]',
        ];

        return $rules;
    }

    private function ambilInput(): array
    {
        $data         = $this->request->getPost(['kode', 'nama', 'kategori', 'merek', 'jumlah', 'kondisi', 'lokasi', 'deskripsi']);
        $data['kode'] = strtoupper(trim((string) $data['kode']));
        $data['slug'] = url_title($data['kode'] . ' ' . (string) $data['nama'], '-', true);

        return $data;
    }

    /** Memindahkan foto yang lolos validasi ke public/uploads/alat dengan nama acak. */
    private function simpanFoto(): ?string
    {
        $file = $this->request->getFile('foto');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $nama = $file->getRandomName();
        $file->move($this->folder, $nama);

        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if ($nama && is_file($this->folder . '/' . $nama)) {
            unlink($this->folder . '/' . $nama);
        }
    }

    private function cariAtau404(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Data alat tidak ditemukan.');
    }
}
