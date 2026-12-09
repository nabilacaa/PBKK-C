<?php

namespace App\Database\Seeds;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\StockLogModel;
use CodeIgniter\Database\Seeder;

/**
 * Kategori, produk, dan gambar contoh. Produk Pertemuan 10 (yang dulu ada di Config/Toko.php)
 * dipindahkan ke database, ditambah empat produk agar pagination (8 per halaman) bisa dicoba.
 * Gambar contoh disalin dari app/Database/Seeds/gambar ke public/uploads/products dengan nama acak.
 */
class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        helper('url');

        $kategoriModel = new CategoryModel();
        $produkModel   = new ProductModel();
        $gambarModel   = new ProductImageModel();
        $logModel      = new StockLogModel();

        if ($produkModel->countAllResults() > 0) {
            return;   // sudah pernah di-seed
        }

        $kategori = [
            'elektronik' => ['Elektronik', 'Gawai dan perangkat audio untuk sehari-hari.'],
            'fashion'    => ['Fashion', 'Pakaian, tas, dan alas kaki yang nyaman dipakai.'],
            'aksesoris'  => ['Aksesoris', 'Pelengkap gaya dan perangkat pintar.'],
            'rumah'      => ['Rumah', 'Perlengkapan kecil untuk meja dan kamar.'],
        ];

        $idKategori = [];
        foreach ($kategori as $slug => [$nama, $deskripsi]) {
            $idKategori[$slug] = $kategoriModel->insert(['name' => $nama, 'description' => $deskripsi], true);
        }

        // [kategori, nama, harga, stok, status, jumlah gambar, deskripsi]
        $produk = [
            ['elektronik', 'Headphone Nirkabel', 299000, 14, 'tersedia', 2, 'Headphone Bluetooth 5.3 dengan peredam bising aktif dan baterai hingga 30 jam.'],
            ['fashion', 'Sneakers Kanvas', 350000, 8, 'tersedia', 2, 'Sepatu kanvas ringan dengan sol karet anti-slip, nyaman dipakai seharian.'],
            ['aksesoris', 'Jam Tangan Pintar', 450000, 5, 'tersedia', 2, 'Pemantau detak jantung, langkah, dan tidur dengan layar AMOLED 1,4 inci.'],
            ['elektronik', 'Speaker Bluetooth', 275000, 0, 'tersedia', 1, 'Speaker portabel tahan cipratan air (IPX5) dengan suara bas yang tebal.'],
            ['fashion', 'Totebag Linen', 89000, 30, 'tersedia', 1, 'Totebag linen tebal dengan kantong dalam berritsleting, muat laptop 14 inci.'],
            ['aksesoris', 'Kacamata Hitam', 129000, 12, 'tersedia', 1, 'Lensa terpolarisasi UV400 dengan bingkai ringan yang tidak mudah patah.'],
            ['rumah', 'Lampu Meja LED', 159000, 9, 'tersedia', 2, 'Tiga tingkat kecerahan dan tiga suhu warna, diisi daya lewat USB-C.'],
            ['rumah', 'Tumbler Stainless', 99000, 21, 'tersedia', 1, 'Menjaga minuman tetap panas 12 jam atau dingin 24 jam, kapasitas 500 ml.'],
            ['fashion', 'Kaos Polos Katun', 79000, 3, 'tersedia', 1, 'Kaos katun combed 30s, tersedia ukuran S sampai XXL.'],
            ['elektronik', 'Mouse Wireless', 119000, 2, 'tersedia', 1, 'Mouse senyap 2,4 GHz dengan DPI yang bisa diatur.'],
            ['aksesoris', 'Dompet Kulit', 189000, 7, 'tersedia', 1, 'Dompet lipat kulit sapi asli dengan enam slot kartu.'],
            ['rumah', 'Bantal Sofa', 69000, 0, 'tidak_tersedia', 1, 'Bantal sofa 45 × 45 cm, sarung bisa dilepas dan dicuci.'],
        ];

        $sumber = __DIR__ . '/gambar';
        $tujuan = FCPATH . 'uploads/products';
        if (! is_dir($tujuan)) {
            mkdir($tujuan, 0755, true);
        }

        foreach ($produk as $i => [$kat, $nama, $harga, $stok, $status, $jumlahGambar, $deskripsi]) {
            $id = $produkModel->insert([
                'id_category' => $idKategori[$kat],
                'name'        => $nama,
                'description' => $deskripsi,
                'price'       => $harga,
                'stock'       => $stok,
                'status'      => $status,
            ], true);

            // Selisih waktu supaya urutan "terbaru" sesuai urutan data.
            $waktu = date('Y-m-d H:i:s', time() - (count($produk) - $i) * 3600);
            $produkModel->builder()->where('id_product', $id)->update(['created_at' => $waktu, 'updated_at' => $waktu]);

            $slug = url_title($nama, '-', true);
            for ($n = 1; $n <= $jumlahGambar; $n++) {
                $berkas = bin2hex(random_bytes(12)) . '.jpg';
                copy("{$sumber}/{$slug}-{$n}.jpg", "{$tujuan}/{$berkas}");
                $gambarModel->insert(['id_product' => $id, 'image' => $berkas, 'is_primary' => $n === 1 ? 1 : 0]);
            }

            $logModel->insert(['id_product' => $id, 'id_user' => 1, 'change' => $stok, 'stock_after' => $stok, 'note' => 'Stok awal']);
        }
    }
}
