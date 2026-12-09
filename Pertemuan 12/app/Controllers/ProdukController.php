<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Etalase publik. Hanya produk berstatus 'tersedia' yang tampil.
 */
class ProdukController extends BaseController
{
    /**
     * GET /produk?q=&kategori=&urut=
     */
    public function index(): string
    {
        $kategoriModel = new CategoryModel();
        $products      = new ProductModel();

        $filter = [
            'q'        => trim((string) $this->request->getGet('q')),
            'kategori' => (string) $this->request->getGet('kategori'),
            'urut'     => (string) $this->request->getGet('urut'),
            'status'   => 'tersedia',
        ];

        // Kategori yang tidak dikenal diabaikan.
        if ($filter['kategori'] !== '' && $kategoriModel->where('slug', $filter['kategori'])->countAllResults() === 0) {
            $filter['kategori'] = '';
        }

        return view('frontend/produk', [
            'title'    => 'Produk | ShopEase',
            'halaman'  => 'produk',
            'kategori' => $kategoriModel->orderBy('name')->findAll(),
            'filter'   => $filter,
            'produk'   => $products->cari($filter)->paginate(ProductModel::PER_HALAMAN),
            'pager'    => $products->pager,
        ]);
    }

    /**
     * GET /produk/(:segment) — detail berdasarkan slug.
     */
    public function detail(string $slug): string
    {
        $products = new ProductModel();
        $produk   = $products->lengkap($slug);

        // Produk yang disembunyikan (tidak_tersedia) diperlakukan seperti tidak ada.
        if ($produk === null || $produk['status'] !== 'tersedia') {
            throw PageNotFoundException::forPageNotFound('Produk dengan alamat tersebut tidak ditemukan.');
        }

        $serupa = $products->cari(['status' => 'tersedia', 'kategori' => (string) $produk['id_category']])
            ->where('products.id_product !=', $produk['id_product'])
            ->findAll(4);

        return view('frontend/produk_detail', [
            'title'   => $produk['name'] . ' | ShopEase',
            'halaman' => 'produk',
            'produk'  => $produk,
            'gambar'  => (new ProductImageModel())->milik((int) $produk['id_product']),
            'serupa'  => $serupa,
        ]);
    }
}
