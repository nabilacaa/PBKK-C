<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\StockLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Inventory Management: daftar stok per tab dan penyesuaian stok dengan riwayat.
 */
class InventoryController extends BaseController
{
    private const TAB = ['semua' => 'Semua', 'rendah' => 'Stok rendah', 'habis' => 'Habis'];

    /**
     * GET /admin/inventory?tab=semua|rendah|habis
     */
    public function index(): string
    {
        $tab = (string) $this->request->getGet('tab');
        $tab = array_key_exists($tab, self::TAB) ? $tab : 'semua';

        $products = new ProductModel();

        return view('panel/inventory/index', [
            'title'     => 'Stok Produk | ShopEase',
            'halaman'   => 'dashboard',
            'panel'     => 'stok',
            'tab'       => $tab,
            'daftarTab' => self::TAB,
            'jumlah'    => $products->statistik(),
            'produk'    => $products->cari(['stok' => $tab === 'semua' ? '' : $tab, 'urut' => 'stok'])->findAll(),
            'riwayat'   => (new StockLogModel())->terbaru(8),
        ]);
    }

    /**
     * POST /admin/inventory/(:num)
     * Stok tidak ditimpa langsung, tetapi ditambah atau dikurangi sebesar "perubahan", lalu dicatat.
     */
    public function adjust(int $id): RedirectResponse
    {
        $products = new ProductModel();
        $produk   = $products->find($id);

        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $data = [
            'perubahan' => trim((string) $this->request->getPost('perubahan')),
            'catatan'   => trim((string) $this->request->getPost('catatan')),
        ];

        $tab     = (string) $this->request->getPost('tab');
        $kembali = redirect()->to('admin/inventory' . (array_key_exists($tab, self::TAB) ? '?tab=' . $tab : ''));

        $aturan = [
            'perubahan' => ['label' => 'Perubahan stok', 'rules' => 'required|integer|not_in_list[0]|greater_than_equal_to[-99999]|less_than_equal_to[99999]'],
            'catatan'   => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[150]'],
        ];

        if (! $this->validateData($data, $aturan, ['perubahan' => ['not_in_list' => 'Perubahan stok tidak boleh 0.']])) {
            return $kembali->with('peringatan', $produk['name'] . ': ' . implode(' ', $this->validator->getErrors()));
        }

        $perubahan = (int) $data['perubahan'];
        $sesudah   = (int) $produk['stock'] + $perubahan;

        if ($sesudah < 0) {
            return $kembali->with('peringatan', $produk['name'] . ': stok hanya ' . $produk['stock'] . ', tidak bisa dikurangi ' . abs($perubahan) . '.');
        }

        $db = db_connect();
        $db->transStart();
        $products->update($id, ['stock' => $sesudah]);
        (new StockLogModel())->insert([
            'id_product'  => $id,
            'id_user'     => pengguna('id_user'),
            'change'      => $perubahan,
            'stock_after' => $sesudah,
            'note'        => $data['catatan'] !== '' ? $data['catatan'] : ($perubahan > 0 ? 'Barang masuk' : 'Barang keluar'),
        ]);
        $db->transComplete();

        return $kembali->with('sukses', 'Stok ' . $produk['name'] . ' ' . ($perubahan > 0 ? '+' : '') . $perubahan . ', sekarang ' . $sesudah . ' unit.');
    }
}
