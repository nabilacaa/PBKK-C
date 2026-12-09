<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Libraries\GambarProduk;
use App\Models\ProductImageModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Galeri gambar produk: jadikan utama dan hapus satu gambar (admin dan operator).
 * Menambah gambar dilakukan dari form ubah produk.
 */
class ImageController extends BaseController
{
    private ProductImageModel $images;

    public function __construct()
    {
        $this->images = new ProductImageModel();
    }

    /**
     * POST /admin/images/(:num)/primary
     */
    public function primary(int $id): RedirectResponse
    {
        $gambar = $this->gambarAtau404($id);
        $this->images->jadikanUtama($id, (int) $gambar['id_product']);

        return redirect()->to('admin/products/' . $gambar['id_product'] . '/edit#galeri')
            ->with('sukses', 'Gambar utama diperbarui.');
    }

    /**
     * POST /admin/images/(:num)/delete
     */
    public function delete(int $id): RedirectResponse
    {
        $gambar    = $this->gambarAtau404($id);
        $idProduct = (int) $gambar['id_product'];
        $kembali   = redirect()->to("admin/products/{$idProduct}/edit#galeri");

        // Produk wajib punya minimal satu gambar, sama seperti saat ditambahkan.
        if ($this->images->jumlah($idProduct) <= 1) {
            return $kembali->with('peringatan', 'Gambar terakhir tidak bisa dihapus. Tambahkan gambar lain dulu.');
        }

        $this->images->delete($id);
        (new GambarProduk())->hapus([$gambar['image']]);
        $this->images->aturUtamaOtomatis($idProduct);

        return $kembali->with('sukses', 'Gambar dihapus.');
    }

    private function gambarAtau404(int $id): array
    {
        $gambar = $this->images->find($id);

        if ($gambar === null) {
            throw PageNotFoundException::forPageNotFound('Gambar tidak ditemukan.');
        }

        return $gambar;
    }
}
