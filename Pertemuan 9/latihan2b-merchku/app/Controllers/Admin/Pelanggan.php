<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Pelanggan extends BaseController
{
    public function index()
    {
        $pelanggan = db_connect()->query(
            "SELECT u.id, u.nama, u.email, u.telepon, u.created_at,
                    COUNT(p.id) AS jumlah_pesanan,
                    COALESCE(SUM(CASE WHEN p.status IN ('dibayar','dikirim','selesai') THEN p.total END), 0) AS total_belanja
             FROM users u LEFT JOIN pesanan p ON p.user_id = u.id
             WHERE u.role = 'pelanggan'
             GROUP BY u.id, u.nama, u.email, u.telepon, u.created_at
             ORDER BY u.nama"
        )->getResultArray();

        return view('admin/pelanggan', ['title' => 'Pelanggan', 'pelanggan' => $pelanggan]);
    }
}
