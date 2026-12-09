<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        helper('url');
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['nama' => 'Administrator Lab', 'username' => 'admin', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Asisten Praktikum', 'username' => 'asisten', 'password' => password_hash('asisten123', PASSWORD_DEFAULT), 'role' => 'asisten', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $alat = [
            ['LAB-001', 'PC Rakitan Core i5', 'Komputer', 'Rakitan', 30, 'Baik', 'Ruang Praktikum 1', 'PC untuk praktikum pemrograman dasar, RAM 16 GB, SSD 512 GB.'],
            ['LAB-002', 'Monitor 24 inci', 'Peripheral', 'Lenovo', 30, 'Baik', 'Ruang Praktikum 1', 'Monitor IPS Full HD untuk setiap meja praktikum.'],
            ['LAB-003', 'Switch 24 Port', 'Jaringan', 'TP-Link', 2, 'Baik', 'Rak Server', 'Switch gigabit unmanaged untuk jaringan ruang praktikum.'],
            ['LAB-004', 'Router Lab', 'Jaringan', 'MikroTik', 6, 'Rusak Ringan', 'Lemari Jaringan', 'Router untuk praktikum konfigurasi jaringan. Satu unit port ether5 tidak stabil.'],
            ['LAB-005', 'Arduino Uno R3', 'Mikrokontroler', 'Arduino', 25, 'Baik', 'Lemari Elektronika', 'Papan mikrokontroler untuk praktikum sistem tertanam.'],
            ['LAB-006', 'ESP32 DevKit', 'Mikrokontroler', 'Espressif', 20, 'Baik', 'Lemari Elektronika', 'Mikrokontroler dengan Wi-Fi dan Bluetooth untuk proyek IoT.'],
            ['LAB-007', 'Multimeter Digital', 'Elektronika', 'Sanwa', 10, 'Baik', 'Lemari Elektronika', 'Alat ukur tegangan, arus, dan resistansi.'],
            ['LAB-008', 'Proyektor', 'Peripheral', 'Epson', 2, 'Rusak Berat', 'Gudang', 'Lampu proyektor mati dan menunggu penggantian.'],
            ['LAB-009', 'Kabel UTP Cat6 (roll)', 'Jaringan', 'Belden', 3, 'Baik', 'Lemari Jaringan', 'Kabel UTP satu roll 305 meter untuk praktikum crimping.'],
            ['LAB-010', 'Laptop Cadangan', 'Komputer', 'ASUS', 5, 'Baik', 'Meja Asisten', 'Laptop pinjaman untuk praktikan yang perangkatnya bermasalah.'],
            ['LAB-011', 'Breadboard 830 Titik', 'Elektronika', 'Generic', 40, 'Baik', 'Lemari Elektronika', 'Papan rangkaian tanpa solder.'],
            ['LAB-012', 'Keyboard USB', 'Peripheral', 'Logitech', 35, 'Rusak Ringan', 'Ruang Praktikum 1', 'Beberapa unit memiliki tombol yang kurang responsif.'],
        ];

        $rows = [];
        foreach ($alat as $i => [$kode, $nama, $kategori, $merek, $jumlah, $kondisi, $lokasi, $deskripsi]) {
            $waktu  = date('Y-m-d H:i:s', strtotime("-{$i} hours"));
            $rows[] = [
                'kode'       => $kode,
                'nama'       => $nama,
                'slug'       => url_title($kode . ' ' . $nama, '-', true),
                'kategori'   => $kategori,
                'merek'      => $merek,
                'jumlah'     => $jumlah,
                'kondisi'    => $kondisi,
                'lokasi'     => $lokasi,
                'deskripsi'  => $deskripsi,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ];
        }
        $this->db->table('alat')->insertBatch($rows);

        $this->db->table('pesan')->insert([
            'nama'       => 'Rina',
            'email'      => 'rina@example.com',
            'isi'        => 'Apakah ESP32 bisa dipinjam untuk tugas akhir selama dua minggu?',
            'created_at' => $now,
        ]);
    }
}
