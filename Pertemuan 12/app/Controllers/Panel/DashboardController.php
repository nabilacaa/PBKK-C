<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StockLogModel;
use App\Models\UserModel;

/**
 * Dashboard Product. Dipakai /admin (auth:admin) dan /operator (auth:operator);
 * admin juga melihat ringkasan akun pengguna.
 */
class DashboardController extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();
        $peran    = pengguna('role');

        return view('panel/dashboard', [
            'title'       => 'Dashboard ' . label_peran($peran) . ' | ShopEase',
            'halaman'     => 'dashboard',
            'panel'       => 'dashboard',
            'stat'        => $products->statistik(),
            'kategori'    => (new CategoryModel())->countAllResults(),
            'perKategori' => $products->perKategori(),
            'perhatian'   => $products->cari(['stok' => 'rendah', 'urut' => 'stok'])->findAll(5),
            'habis'       => $products->cari(['stok' => 'habis'])->findAll(5),
            'terbaru'     => $products->cari(['urut' => 'terbaru'])->findAll(4),
            'riwayat'     => (new StockLogModel())->terbaru(5),
            'akun'        => $peran === 'admin' ? (new UserModel())->jumlahPerPeran() : null,
        ]);
    }
}
