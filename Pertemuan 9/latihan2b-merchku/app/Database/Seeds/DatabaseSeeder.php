<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        helper('url');
        $now = date('Y-m-d H:i:s');
        $ts  = ['created_at' => $now, 'updated_at' => $now];

        // Akun
        $this->db->table('users')->insertBatch([
            ['nama' => 'Admin MerchKu', 'email' => 'admin@merchku.test', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'telepon' => null, 'alamat' => null] + $ts,
            ['nama' => 'Sari Wulandari', 'email' => 'sari@example.com', 'password' => password_hash('sari12345', PASSWORD_DEFAULT), 'role' => 'pelanggan', 'telepon' => '081200000001', 'alamat' => "Asrama Mahasiswa Blok C No. 12\nSurabaya 60111"] + $ts,
            ['nama' => 'Raka Aditya', 'email' => 'raka@example.com', 'password' => password_hash('raka12345', PASSWORD_DEFAULT), 'role' => 'pelanggan', 'telepon' => '081200000002', 'alamat' => "Jl. Contoh No. 5\nSurabaya 60117"] + $ts,
        ]);

        // Kategori
        $kat = [];
        foreach (['Kaos', 'Hoodie', 'Tas', 'Aksesoris'] as $n) {
            $this->db->table('kategori')->insert(['nama' => $n, 'slug' => url_title($n, '-', true)] + $ts);
            $kat[$n] = $this->db->insertID();
        }

        // Produk: [kategori, nama, harga, stok, foto, aktif, deskripsi]
        $produk = [
            ['Kaos', 'Kaos Logo Navy', 95000, 24, 'seed-kaos-navy.png', 1, 'Kaos katun combed 24s dengan sablon logo di dada. Tersedia ukuran S sampai XL.'],
            ['Kaos', 'Kaos Coding Putih', 95000, 18, 'seed-kaos-putih.png', 1, 'Kaos putih bertema pemrograman, bahan adem untuk dipakai kuliah.'],
            ['Hoodie', 'Hoodie Abu Misty', 185000, 10, 'seed-hoodie-abu.png', 1, 'Hoodie fleece tebal dengan kantong depan. Cocok untuk ruang kelas yang dingin.'],
            ['Hoodie', 'Hoodie Maroon', 185000, 3, 'seed-hoodie-maroon.png', 1, 'Edisi warna maroon, stok terbatas.'],
            ['Tas', 'Totebag Kanvas', 65000, 30, 'seed-totebag-kanvas.png', 1, 'Totebag kanvas tebal, muat laptop 14 inci.'],
            ['Aksesoris', 'Tumbler 500 ml', 85000, 15, 'seed-tumbler.png', 1, 'Tumbler stainless dua lapis, menjaga minuman tetap dingin.'],
            ['Aksesoris', 'Stiker Pack', 15000, 120, 'seed-stiker-pack.png', 1, 'Satu paket berisi tiga stiker vinyl tahan air.'],
            ['Aksesoris', 'Lanyard ID Card', 25000, 40, 'seed-lanyard.png', 1, 'Lanyard dengan tempat kartu identitas.'],
            ['Aksesoris', 'Topi Hitam', 75000, 0, 'seed-topi.png', 1, 'Topi baseball dengan bordir logo. Sedang habis.'],
            ['Kaos', 'Kaos Angkatan 2023', 90000, 5, null, 0, 'Produk lama yang sudah tidak dijual.'],
        ];
        $pid = [];
        foreach ($produk as [$k, $nama, $harga, $stok, $foto, $aktif, $desk]) {
            $this->db->table('produk')->insert([
                'kategori_id' => $kat[$k], 'nama' => $nama, 'slug' => url_title($nama, '-', true), 'deskripsi' => $desk,
                'harga' => $harga, 'stok' => $stok, 'foto' => $foto, 'aktif' => $aktif,
            ] + $ts);
            $pid[$nama] = $this->db->insertID();
        }

        // Beberapa pesanan lama agar dashboard dan riwayat berisi data
        $pesanan = [
            ['INV-20261120-0001', 2, 'selesai', '-18 days', [['Kaos Logo Navy', 95000, 2], ['Stiker Pack', 15000, 3]], 'RESI0001'],
            ['INV-20261128-0002', 3, 'dikirim', '-10 days', [['Hoodie Abu Misty', 185000, 1], ['Totebag Kanvas', 65000, 1]], 'RESI0002'],
            ['INV-20261205-0003', 2, 'dibayar', '-4 days', [['Kaos Angkatan 2023', 90000, 1], ['Lanyard ID Card', 25000, 2]], null],
            ['INV-20261208-0004', 3, 'baru', '-1 days', [['Tumbler 500 ml', 85000, 1]], null],
        ];
        foreach ($pesanan as [$kode, $uid, $status, $kapan, $items, $resi]) {
            $subtotal = array_sum(array_map(static fn ($i) => $i[1] * $i[2], $items));
            $ongkir   = $subtotal >= 300000 ? 0 : 15000;
            $waktu    = date('Y-m-d H:i:s', strtotime($kapan));
            $user     = $this->db->table('users')->where('id', $uid)->get()->getRowArray();
            $this->db->table('pesanan')->insert([
                'kode' => $kode, 'user_id' => $uid, 'nama_penerima' => $user['nama'], 'telepon' => $user['telepon'], 'alamat' => $user['alamat'],
                'metode_bayar' => 'transfer', 'subtotal' => $subtotal, 'ongkir' => $ongkir, 'total' => $subtotal + $ongkir,
                'status' => $status, 'resi' => $resi, 'created_at' => $waktu, 'updated_at' => $waktu,
            ]);
            $id = $this->db->insertID();
            foreach ($items as [$nama, $harga, $qty]) {
                $this->db->table('pesanan_item')->insert([
                    'pesanan_id' => $id, 'produk_id' => $pid[$nama], 'nama_produk' => $nama, 'harga' => $harga, 'qty' => $qty, 'subtotal' => $harga * $qty,
                ]);
            }
        }
    }
}
