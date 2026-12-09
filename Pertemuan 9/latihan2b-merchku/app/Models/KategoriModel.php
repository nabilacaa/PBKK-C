<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table         = 'kategori';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'slug'];
    protected $useTimestamps = true;

    /** Kategori beserta jumlah produk aktif, untuk chip di katalog. */
    public function denganJumlah(): array
    {
        return $this->select('kategori.*, COUNT(p.id) AS jumlah')
            ->join('produk p', 'p.kategori_id = kategori.id AND p.aktif = 1', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama')
            ->findAll();
    }
}
