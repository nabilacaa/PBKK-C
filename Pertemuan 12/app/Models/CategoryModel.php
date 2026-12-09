<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id_category';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'slug', 'description'];
    protected $useTimestamps = true;

    // Slug dibuat otomatis dari nama setiap kali nama disimpan.
    protected $beforeInsert = ['isiSlug'];
    protected $beforeUpdate = ['isiSlug'];

    protected function isiSlug(array $data): array
    {
        if (isset($data['data']['name'])) {
            helper('katalog');
            $id = isset($data['id']) ? (int) (is_array($data['id']) ? $data['id'][0] : $data['id']) : null;
            $data['data']['slug'] = slug_unik($this, $data['data']['name'], $id);
        }

        return $data;
    }

    /**
     * Semua kategori beserta jumlah produknya (kategori kosong tetap ikut).
     */
    public function denganJumlahProduk(): array
    {
        return $this->select('categories.*, COUNT(products.id_product) AS jumlah_produk')
            ->join('products', 'products.id_category = categories.id_category', 'left')
            ->groupBy('categories.id_category')
            ->orderBy('categories.name')
            ->findAll();
    }

    /**
     * Pilihan dropdown: [id_category => name].
     *
     * @return array<int, string>
     */
    public function opsi(): array
    {
        return array_column($this->orderBy('name')->findAll(), 'name', 'id_category');
    }
}
