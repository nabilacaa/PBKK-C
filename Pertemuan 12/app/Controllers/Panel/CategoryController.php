<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CRUD kategori untuk admin dan operator. Hapus kategori hanya untuk admin.
 */
class CategoryController extends BaseController
{
    private CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel();
    }

    /**
     * GET /admin/categories
     */
    public function index(): string
    {
        return view('panel/categories/index', [
            'title'    => 'Kelola Kategori | ShopEase',
            'halaman'  => 'dashboard',
            'panel'    => 'kategori',
            'kategori' => $this->categories->denganJumlahProduk(),
        ]);
    }

    /**
     * GET /admin/categories/create
     */
    public function create(): string
    {
        return view('panel/categories/form', [
            'title'    => 'Tambah Kategori | ShopEase',
            'halaman'  => 'dashboard',
            'panel'    => 'kategori',
            'kategori' => null,
        ]);
    }

    /**
     * POST /admin/categories
     */
    public function store(): RedirectResponse
    {
        $data = $this->isian();

        if (! $this->validateData($data, $this->aturan(), $this->pesan())) {
            return redirect()->to('admin/categories/create')
                ->with('galat', $this->validator->getErrors())->with('lama', $data);
        }

        $this->categories->insert($data);

        return redirect()->to('admin/categories')->with('sukses', 'Kategori "' . $data['name'] . '" berhasil ditambahkan.');
    }

    /**
     * GET /admin/categories/(:num)/edit
     */
    public function edit(int $id): string
    {
        return view('panel/categories/form', [
            'title'    => 'Ubah Kategori | ShopEase',
            'halaman'  => 'dashboard',
            'panel'    => 'kategori',
            'kategori' => $this->kategoriAtau404($id),
        ]);
    }

    /**
     * POST /admin/categories/(:num)/update
     */
    public function update(int $id): RedirectResponse
    {
        $this->kategoriAtau404($id);
        $data = $this->isian();

        if (! $this->validateData($data, $this->aturan($id), $this->pesan())) {
            return redirect()->to("admin/categories/{$id}/edit")
                ->with('galat', $this->validator->getErrors())->with('lama', $data);
        }

        $this->categories->update($id, $data);

        return redirect()->to('admin/categories')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    /**
     * POST /admin/categories/(:num)/delete — hanya admin.
     */
    public function delete(int $id): RedirectResponse
    {
        $kategori = $this->kategoriAtau404($id);
        $dipakai  = (new ProductModel())->where('id_category', $id)->countAllResults();

        // Dicek di controller agar pesannya jelas; foreign key ON DELETE RESTRICT tetap menjadi pengaman di database.
        if ($dipakai > 0) {
            return redirect()->to('admin/categories')
                ->with('peringatan', 'Kategori "' . $kategori['name'] . '" masih dipakai ' . $dipakai . ' produk, jadi belum bisa dihapus.');
        }

        $this->categories->delete($id);

        return redirect()->to('admin/categories')->with('sukses', 'Kategori "' . $kategori['name'] . '" sudah dihapus.');
    }

    // ------------------------------------------------------------------

    private function isian(): array
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ];
    }

    /**
     * Nama kategori unik. Saat ubah, baris kategori itu sendiri dikecualikan dari pengecekan.
     */
    private function aturan(?int $id = null): array
    {
        return [
            'name'        => ['label' => 'Nama kategori', 'rules' => 'required|min_length[3]|max_length[100]|is_unique[categories.name,id_category,' . ($id ?? 0) . ']'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }

    private function pesan(): array
    {
        return ['name' => ['is_unique' => 'Nama kategori ini sudah ada.']];
    }

    private function kategoriAtau404(int $id): array
    {
        $kategori = $this->categories->find($id);

        if ($kategori === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $kategori;
    }
}
