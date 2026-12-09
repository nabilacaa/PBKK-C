<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class ContactController extends BaseController
{
    /**
     * Pilihan topik pesan. Dipakai di view (dropdown) dan di aturan in_list.
     */
    private const TOPIK = ['Pertanyaan Produk', 'Status Pesanan', 'Kerja Sama', 'Lainnya'];

    /**
     * Tugas 2: halaman Contact (GET /contact).
     */
    public function index(): string
    {
        $data = [
            'title'   => 'Hubungi Kami | ShopEase',
            'halaman' => 'contact',
            'topik'   => self::TOPIK,
        ];

        return view('frontend/contact', $data);
    }

    /**
     * Memproses formulir kontak (POST /contact).
     */
    public function send(): RedirectResponse
    {
        $aturan = [
            'nama'  => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[80]'],
            'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
            'topik' => ['label' => 'Topik', 'rules' => 'required|in_list[' . implode(',', self::TOPIK) . ']'],
            'pesan' => ['label' => 'Pesan', 'rules' => 'required|min_length[10]|max_length[1000]'],
        ];

        // Pesan khusus untuk topik; pesan aturan lain diambil dari app/Language/id/Validation.php.
        $pesanGalat = [
            'topik' => ['in_list' => 'Pilih salah satu topik yang tersedia.'],
        ];

        if (! $this->validate($aturan, $pesanGalat)) {
            return redirect()->route('contact')
                ->withInput()
                ->with('galat', $this->validator->getErrors());
        }

        $isian = $this->validator->getValidated();

        // Belum ada database: pesan disimpan sebagai satu baris JSON di folder writable.
        $folder = WRITEPATH . 'pesan';
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $baris = json_encode([
            'waktu' => date('Y-m-d H:i:s'),
            'nama'  => trim($isian['nama']),
            'email' => $isian['email'],
            'topik' => $isian['topik'],
            'pesan' => trim($isian['pesan']),
        ], JSON_UNESCAPED_UNICODE);

        file_put_contents($folder . '/kontak.jsonl', $baris . PHP_EOL, FILE_APPEND | LOCK_EX);

        return redirect()->route('contact')
            ->with('terkirim', 'Terima kasih, ' . trim($isian['nama']) . '. Pesanmu sudah kami terima dan akan dibalas lewat email.');
    }
}
