<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    /**
     * Halaman Home: sambutan, kategori, dan produk terbaru yang tersedia (dari database).
     */
    public function index(): string
    {
        $products = new ProductModel();

        $data = [
            'title'    => 'ShopEase Online Store',
            'halaman'  => 'home',
            'kategori' => (new CategoryModel())->orderBy('name')->findAll(4),
            'unggulan' => $products->cari(['status' => 'tersedia', 'urut' => 'terbaru'])->findAll(4),
            'jumlah'   => $products->where('status', 'tersedia')->countAllResults(),
        ];

        return view('frontend/home', $data);
    }

    /**
     * Tugas 1: halaman About.
     */
    public function about(): string
    {
        $data = [
            'title'   => 'Tentang Kami | ShopEase',
            'halaman' => 'about',
            'nilai'   => [
                ['bi-tag', 'Harga apa adanya', 'Harga di katalog sudah final, tanpa biaya tersembunyi saat checkout.'],
                ['bi-box-seam', 'Dikemas rapi', 'Setiap pesanan dibungkus bubble wrap dan kardus tebal.'],
                ['bi-arrow-counterclockwise', 'Retur 7 hari', 'Barang tidak sesuai bisa dikembalikan dalam 7 hari.'],
                ['bi-chat-heart', 'Dijawab orang', 'Pertanyaan dibalas tim kami, bukan balasan otomatis.'],
            ],
            'langkah' => [
                ['Pilih produk', 'Telusuri katalog dan buka detail produk.'],
                ['Hubungi kami', 'Kirim pertanyaan lewat halaman Contact.'],
                ['Terima pesanan', 'Barang dikirim ke alamatmu 2–4 hari kerja.'],
            ],
        ];

        return view('frontend/about', $data);
    }
}
