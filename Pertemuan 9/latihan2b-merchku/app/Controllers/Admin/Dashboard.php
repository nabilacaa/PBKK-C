<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('admin/dashboard', [
            'title'     => 'Dashboard',
            // omzet dihitung dari pesanan yang sudah dibayar
            'omzet'     => (int) ($db->table('pesanan')->selectSum('total')->whereIn('status', ['dibayar', 'dikirim', 'selesai'])->get()->getRow()->total ?? 0),
            'perStatus' => array_column($db->table('pesanan')->select('status, COUNT(*) AS n')->groupBy('status')->get()->getResultArray(), 'n', 'status'),
            'pelanggan' => $db->table('users')->where('role', 'pelanggan')->countAllResults(),
            'menipis'   => $db->table('produk')->where('aktif', 1)->where('stok <=', toko('stokMenipis'))->orderBy('stok')->get()->getResultArray(),
            'terlaris'  => $db->query(
                "SELECT pi.nama_produk, SUM(pi.qty) AS terjual, SUM(pi.subtotal) AS pendapatan
                 FROM pesanan_item pi JOIN pesanan p ON p.id = pi.pesanan_id
                 WHERE p.status IN ('dibayar','dikirim','selesai')
                 GROUP BY pi.produk_id, pi.nama_produk ORDER BY terjual DESC LIMIT 5"
            )->getResultArray(),
        ]);
    }
}
