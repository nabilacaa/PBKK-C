<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table         = 'product_images';
    protected $primaryKey    = 'id_image';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_product', 'image', 'is_primary'];
    protected $useTimestamps = true;
    protected $updatedField  = '';   // tabel ini hanya punya created_at

    public const MAKS_PER_PRODUK = 6;

    /**
     * Semua gambar satu produk, gambar utama di urutan pertama.
     */
    public function milik(int $idProduct): array
    {
        return $this->where('id_product', $idProduct)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('id_image', 'ASC')
            ->findAll();
    }

    public function jumlah(int $idProduct): int
    {
        return $this->where('id_product', $idProduct)->countAllResults();
    }

    /**
     * Menjadikan satu gambar sebagai gambar utama; gambar lain produk yang sama dilepas.
     */
    public function jadikanUtama(int $idImage, int $idProduct): void
    {
        $this->builder()->where('id_product', $idProduct)->update(['is_primary' => 0]);
        $this->builder()->where('id_image', $idImage)->update(['is_primary' => 1]);
    }

    /**
     * Bila produk punya gambar tetapi tidak ada yang utama (misalnya gambar utama baru dihapus),
     * gambar paling lama dijadikan utama.
     */
    public function aturUtamaOtomatis(int $idProduct): void
    {
        $utama = $this->where('id_product', $idProduct)->where('is_primary', 1)->countAllResults();
        if ($utama > 0) {
            return;
        }

        $pertama = $this->where('id_product', $idProduct)->orderBy('id_image', 'ASC')->first();
        if ($pertama !== null) {
            $this->jadikanUtama((int) $pertama['id_image'], $idProduct);
        }
    }
}
