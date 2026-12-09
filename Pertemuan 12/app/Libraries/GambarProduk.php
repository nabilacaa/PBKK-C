<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Menyimpan dan menghapus berkas gambar produk di public/uploads/products.
 * Pemeriksaan jenis dan ukuran berkas dilakukan lebih dulu oleh aturan validasi di controller.
 */
class GambarProduk
{
    /** Batas jumlah berkas dalam satu kali kirim formulir. */
    public const MAKS_SEKALI = 4;

    /** Aturan validasi berkas bawaan CodeIgniter untuk input images[]. */
    public const ATURAN = 'is_image[images]|mime_in[images,image/jpeg,image/png,image/webp]'
        . '|ext_in[images,jpg,jpeg,png,webp]|max_size[images,2048]|max_dims[images,4000,4000]';

    private string $folder;

    public function __construct()
    {
        $this->folder = FCPATH . 'uploads/products';

        if (! is_dir($this->folder)) {
            mkdir($this->folder, 0755, true);
        }
    }

    /**
     * Berkas yang benar-benar diunggah dari input images[] (slot kosong diabaikan).
     *
     * @return list<UploadedFile>
     */
    public static function dariRequest(): array
    {
        $files = service('request')->getFileMultiple('images') ?? [];

        return array_values(array_filter($files, static fn ($f) => $f->getError() !== UPLOAD_ERR_NO_FILE));
    }

    /**
     * Memindahkan berkas ke folder upload dengan nama acak.
     * Ekstensi diambil dari jenis isi berkas (guessExtension), bukan dari nama aslinya.
     *
     * @param list<UploadedFile> $files
     *
     * @return list<string> nama berkas yang tersimpan
     */
    public function simpan(array $files): array
    {
        $tersimpan = [];

        foreach ($files as $file) {
            if (! $file->isValid() || $file->hasMoved()) {
                continue;
            }

            $nama = bin2hex(random_bytes(12)) . '.' . $file->guessExtension();
            $file->move($this->folder, $nama);
            $tersimpan[] = $nama;
        }

        return $tersimpan;
    }

    /**
     * Menghapus berkas dari folder upload. basename() mencegah path keluar dari folder.
     *
     * @param list<string> $nama
     */
    public function hapus(array $nama): void
    {
        foreach ($nama as $n) {
            $path = $this->folder . DIRECTORY_SEPARATOR . basename($n);
            if ($n !== '' && is_file($path)) {
                unlink($path);
            }
        }
    }
}
