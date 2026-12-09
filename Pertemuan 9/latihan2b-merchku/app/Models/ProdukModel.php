<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $returnType    = 'array';
    protected $allowedFields = ['kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'stok', 'foto', 'aktif'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'kategori_id' => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[kategori.id]'],
        'nama'        => ['label' => 'Nama produk', 'rules' => 'required|min_length[3]|max_length[100]'],
        'harga'       => ['label' => 'Harga', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[100000000]'],
        'stok'        => ['label' => 'Stok', 'rules' => 'required|is_natural|less_than_equal_to[100000]'],
        'deskripsi'   => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[2000]'],
        'aktif'       => ['label' => 'Status tampil', 'rules' => 'required|in_list[0,1]'],
    ];

    /** Produk yang tampil di toko: hanya yang aktif. */
    public function katalog(?string $q, ?string $kategori, string $urut): self
    {
        $this->select('produk.*, k.nama AS kategori, k.slug AS kategori_slug')
            ->join('kategori k', 'k.id = produk.kategori_id')
            ->where('produk.aktif', 1);

        if ($q) {
            $this->groupStart()->like('produk.nama', $q)->orLike('produk.deskripsi', $q)->groupEnd();
        }
        if ($kategori) {
            $this->where('k.slug', $kategori);
        }

        return match ($urut) {
            'murah'  => $this->orderBy('produk.harga', 'ASC'),
            'mahal'  => $this->orderBy('produk.harga', 'DESC'),
            default  => $this->orderBy('produk.created_at', 'DESC')->orderBy('produk.id', 'DESC'),
        };
    }

    /** Produk yang pernah dipesan tidak boleh dihapus, hanya disembunyikan. */
    public function pernahDipesan(int $id): bool
    {
        return $this->db->table('pesanan_item')->where('produk_id', $id)->countAllResults() > 0;
    }
}
