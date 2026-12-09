<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id_product';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_category', 'name', 'slug', 'description', 'price', 'stock', 'status'];
    protected $useTimestamps = true;

    protected $beforeInsert = ['isiSlug'];
    protected $beforeUpdate = ['isiSlug'];

    public const STATUS            = ['tersedia', 'tidak_tersedia'];
    public const BATAS_STOK_RENDAH = 5;
    public const PER_HALAMAN       = 8;

    /** Pilihan urutan daftar produk: kunci => [kolom, arah, label]. */
    public const URUTAN = [
        'terbaru'     => ['products.created_at', 'DESC', 'Terbaru'],
        'harga_naik'  => ['products.price', 'ASC', 'Harga termurah'],
        'harga_turun' => ['products.price', 'DESC', 'Harga termahal'],
        'stok'        => ['products.stock', 'ASC', 'Stok paling sedikit'],
        'nama'        => ['products.name', 'ASC', 'Nama A–Z'],
    ];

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
     * Menyiapkan query daftar produk dengan nama kategori dan gambar utama, lalu menerapkan filter.
     * Dipakai panel (semua status) dan etalase (hanya 'tersedia'). Hasilnya dilanjutkan dengan paginate() atau find().
     *
     * Filter: q (kata kunci), kategori (id atau slug), status, stok (rendah|habis), urut.
     */
    public function cari(array $f = []): static
    {
        $this->select('products.*, categories.name AS category, categories.slug AS category_slug, pi.image')
            ->join('categories', 'categories.id_category = products.id_category')
            ->join('product_images pi', 'pi.id_product = products.id_product AND pi.is_primary = 1', 'left');

        if (($f['q'] ?? '') !== '') {
            // like() hanya mengamankan tanda kutip, bukan wildcard. Karakter % dan _ dari pengguna
            // diberi awalan '!' (karakter escape LIKE milik CodeIgniter) agar dicari sebagai huruf biasa.
            $kata = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $f['q']);
            $this->groupStart()
                ->like('products.name', $kata)
                ->orLike('products.description', $kata)
                ->groupEnd();
        }

        if (($f['kategori'] ?? '') !== '') {
            ctype_digit((string) $f['kategori'])
                ? $this->where('products.id_category', (int) $f['kategori'])
                : $this->where('categories.slug', $f['kategori']);
        }

        if (in_array($f['status'] ?? '', self::STATUS, true)) {
            $this->where('products.status', $f['status']);
        }

        if (($f['stok'] ?? '') === 'habis') {
            $this->where('products.stock', 0);
        } elseif (($f['stok'] ?? '') === 'rendah') {
            $this->where('products.stock >', 0)->where('products.stock <=', self::BATAS_STOK_RENDAH);
        }

        [$kolom, $arah] = self::URUTAN[$f['urut'] ?? ''] ?? self::URUTAN['terbaru'];
        $this->orderBy($kolom, $arah)->orderBy('products.id_product', 'DESC');

        return $this;
    }

    /**
     * Satu produk lengkap dengan nama kategori, berdasarkan id atau slug.
     */
    public function lengkap(int|string $kunci): ?array
    {
        $this->select('products.*, categories.name AS category, categories.slug AS category_slug')
            ->join('categories', 'categories.id_category = products.id_category');

        is_int($kunci) ? $this->where('products.id_product', $kunci) : $this->where('products.slug', $kunci);

        return $this->first();
    }

    /**
     * Angka ringkasan dashboard dalam satu query.
     */
    public function statistik(): array
    {
        $b   = self::BATAS_STOK_RENDAH;
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'tersedia'), 0)                 AS tersedia,
                    COALESCE(SUM(status = 'tidak_tersedia'), 0)           AS tidak_tersedia,
                    COALESCE(SUM(stock = 0), 0)                           AS habis,
                    COALESCE(SUM(stock BETWEEN 1 AND {$b}), 0)            AS rendah,
                    COALESCE(SUM(stock), 0)                               AS unit,
                    COALESCE(SUM(stock * price), 0)                       AS nilai
             FROM products"
        )->getRowArray();

        return array_map(static fn ($v) => (float) $v, $row);
    }

    /**
     * Jumlah produk dan unit stok per kategori.
     */
    public function perKategori(): array
    {
        return $this->db->table('categories c')
            ->select('c.name, COUNT(p.id_product) AS produk, COALESCE(SUM(p.stock), 0) AS unit')
            ->join('products p', 'p.id_category = c.id_category', 'left')
            ->groupBy('c.id_category')
            ->orderBy('produk', 'DESC')
            ->get()->getResultArray();
    }
}
