<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produk extends BaseController
{
    private ProdukModel $model;
    private string $folder;

    public function __construct()
    {
        $this->model  = new ProdukModel();
        $this->folder = FCPATH . 'uploads/produk';
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $this->model->select('produk.*, k.nama AS kategori')->join('kategori k', 'k.id = produk.kategori_id');
        if ($q) {
            $this->model->like('produk.nama', $q);
        }

        return view('admin/produk/index', [
            'title'  => 'Produk',
            'produk' => $this->model->orderBy('produk.aktif', 'DESC')->orderBy('produk.nama')->paginate(10),
            'pager'  => $this->model->pager,
            'q'      => $q,
        ]);
    }

    public function new()
    {
        return view('admin/produk/form', ['title' => 'Tambah Produk', 'p' => null, 'kategori' => (new KategoriModel())->orderBy('nama')->findAll()]);
    }

    public function create()
    {
        $data = $this->input();
        if (! $this->validateData($data, $this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data['foto'] = $this->simpanFoto();
        $this->model->insert($data);

        return redirect()->to('admin/produk')->with('success', "Produk {$data['nama']} ditambahkan.");
    }

    public function edit(int $id)
    {
        return view('admin/produk/form', ['title' => 'Ubah Produk', 'p' => $this->cari($id), 'kategori' => (new KategoriModel())->orderBy('nama')->findAll()]);
    }

    public function update(int $id)
    {
        $lama = $this->cari($id);
        $data = $this->input();
        if (! $this->validateData($data, $this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($foto = $this->simpanFoto()) {
            $data['foto'] = $foto;
            $this->hapusFoto($lama['foto']);
        }
        $this->model->update($id, $data);

        return redirect()->to('admin/produk')->with('success', "Produk {$data['nama']} diperbarui.");
    }

    /**
     * Produk yang pernah dipesan hanya disembunyikan (aktif = 0) agar riwayat pesanan tetap utuh.
     * Produk yang belum pernah dipesan dihapus beserta fotonya.
     */
    public function delete(int $id)
    {
        $p = $this->cari($id);

        if ($this->model->pernahDipesan($id)) {
            $this->model->update($id, ['aktif' => 0]);

            return redirect()->to('admin/produk')->with('success', "{$p['nama']} pernah dipesan, jadi hanya disembunyikan dari toko.");
        }

        $this->model->delete($id);
        $this->hapusFoto($p['foto']);

        return redirect()->to('admin/produk')->with('success', "{$p['nama']} dihapus.");
    }

    private function input(): array
    {
        $d          = $this->request->getPost(['kategori_id', 'nama', 'harga', 'stok', 'deskripsi']);
        $d['aktif'] = $this->request->getPost('aktif') ? '1' : '0';
        $d['harga'] = preg_replace('/\D/', '', (string) $d['harga']);   // "95.000" -> "95000"
        $d['slug']  = url_title((string) $d['nama'], '-', true);

        return $d;
    }

    private function aturan(?int $id = null): array
    {
        $r          = $this->model->getValidationRules();
        $r['slug']  = ['label' => 'Nama produk', 'rules' => 'is_unique[produk.slug,id,' . ($id ?? 0) . ']', 'errors' => ['is_unique' => 'Nama produk sudah dipakai produk lain.']];
        $r['foto']  = ['label' => 'Foto', 'rules' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|ext_in[foto,jpg,jpeg,png]|max_size[foto,2048]'];

        return $r;
    }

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
        // foto contoh dari seeder (awalan "seed-") tidak ikut dihapus
        if ($nama && ! str_starts_with($nama, 'seed-') && is_file($this->folder . '/' . $nama)) {
            unlink($this->folder . '/' . $nama);
        }
    }

    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
    }
}
