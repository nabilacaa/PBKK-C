<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Libraries\GambarProduk;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\StockLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

/**
 * CRUD produk untuk admin dan operator (filter auth:admin,operator).
 * Hapus produk hanya untuk admin (route terpisah dengan filter auth:admin).
 */
class ProductController extends BaseController
{
    private ProductModel $products;
    private ProductImageModel $images;
    private GambarProduk $berkas;

    public function __construct()
    {
        $this->products = new ProductModel();
        $this->images   = new ProductImageModel();
        $this->berkas   = new GambarProduk();
    }

    /**
     * GET /admin/products?q=&kategori=&status=&stok=&urut=
     */
    public function index(): string
    {
        $filter = [
            'q'        => trim((string) $this->request->getGet('q')),
            'kategori' => (string) $this->request->getGet('kategori'),
            'status'   => (string) $this->request->getGet('status'),
            'stok'     => (string) $this->request->getGet('stok'),
            'urut'     => (string) $this->request->getGet('urut'),
        ];

        return view('panel/products/index', [
            'title'    => 'Kelola Produk | ShopEase',
            'halaman'  => 'dashboard',
            'panel'    => 'produk',
            'produk'   => $this->products->cari($filter)->paginate(ProductModel::PER_HALAMAN),
            'pager'    => $this->products->pager,
            'filter'   => $filter,
            'kategori' => (new CategoryModel())->opsi(),
        ]);
    }

    /**
     * GET /admin/products/(:num)
     */
    public function show(int $id): string
    {
        $produk = $this->produkAtau404($id);

        return view('panel/products/show', [
            'title'   => $produk['name'] . ' | ShopEase',
            'halaman' => 'dashboard',
            'panel'   => 'produk',
            'produk'  => $produk,
            'gambar'  => $this->images->milik($id),
            'riwayat' => (new StockLogModel())->terbaru(5, $id),
        ]);
    }

    /**
     * GET /admin/products/create
     */
    public function create(): string
    {
        return view('panel/products/form', [
            'title'    => 'Tambah Produk | ShopEase',
            'halaman'  => 'dashboard',
            'panel'    => 'produk',
            'produk'   => null,
            'kategori' => (new CategoryModel())->opsi(),
        ]);
    }

    /**
     * POST /admin/products
     */
    public function store(): RedirectResponse
    {
        $data  = $this->isian();
        $files = GambarProduk::dariRequest();

        $aturan           = $this->aturan();
        $aturan['images'] = ['label' => 'Gambar', 'rules' => 'uploaded[images]|' . GambarProduk::ATURAN];

        if (! $this->periksa($data, $aturan, $files, 0)) {
            return redirect()->to('admin/products/create')
                ->with('galat', $this->validator->getErrors())->with('lama', $data);
        }

        $db        = db_connect();
        $tersimpan = [];
        $db->transBegin();

        try {
            $id = $this->products->insert($data, true);
            if (! $id) {
                throw new \RuntimeException('Produk gagal disimpan.');
            }

            $tersimpan = $this->berkas->simpan($files);
            foreach ($tersimpan as $urut => $nama) {
                $this->images->insert(['id_product' => $id, 'image' => $nama, 'is_primary' => $urut === 0 ? 1 : 0]);
            }

            $this->catatStok((int) $id, (int) $data['stock'], (int) $data['stock'], 'Stok awal');
            $db->transCommit();
        } catch (Throwable $e) {
            // Database dibatalkan, dan berkas yang sudah terlanjur dipindah ikut dihapus.
            $db->transRollback();
            $this->berkas->hapus($tersimpan);
            log_message('error', 'Simpan produk: ' . $e->getMessage());

            return redirect()->to('admin/products/create')
                ->with('peringatan', 'Produk gagal disimpan. Coba lagi.')->with('lama', $data);
        }

        return redirect()->to('admin/products')->with('sukses', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
    }

    /**
     * GET /admin/products/(:num)/edit
     */
    public function edit(int $id): string
    {
        return view('panel/products/form', [
            'title'    => 'Ubah Produk | ShopEase',
            'halaman'  => 'dashboard',
            'panel'    => 'produk',
            'produk'   => $this->produkAtau404($id),
            'gambar'   => $this->images->milik($id),
            'kategori' => (new CategoryModel())->opsi(),
        ]);
    }

    /**
     * POST /admin/products/(:num)/update
     */
    public function update(int $id): RedirectResponse
    {
        $lama  = $this->produkAtau404($id);
        $data  = $this->isian();
        $files = GambarProduk::dariRequest();

        $aturan           = $this->aturan();
        $aturan['images'] = ['label' => 'Gambar', 'rules' => GambarProduk::ATURAN];   // opsional saat ubah

        if (! $this->periksa($data, $aturan, $files, $this->images->jumlah($id))) {
            return redirect()->to("admin/products/{$id}/edit")
                ->with('galat', $this->validator->getErrors())->with('lama', $data);
        }

        $db        = db_connect();
        $tersimpan = [];
        $db->transBegin();

        try {
            $this->products->update($id, $data);

            $tersimpan = $this->berkas->simpan($files);
            foreach ($tersimpan as $nama) {
                $this->images->insert(['id_product' => $id, 'image' => $nama, 'is_primary' => 0]);
            }
            $this->images->aturUtamaOtomatis($id);

            $selisih = (int) $data['stock'] - (int) $lama['stock'];
            if ($selisih !== 0) {
                $this->catatStok($id, $selisih, (int) $data['stock'], 'Diubah dari form produk');
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            $this->berkas->hapus($tersimpan);
            log_message('error', 'Ubah produk: ' . $e->getMessage());

            return redirect()->to("admin/products/{$id}/edit")
                ->with('peringatan', 'Perubahan gagal disimpan. Coba lagi.')->with('lama', $data);
        }

        return redirect()->to("admin/products/{$id}")->with('sukses', 'Produk berhasil diperbarui.');
    }

    /**
     * POST /admin/products/(:num)/delete — hanya admin.
     */
    public function delete(int $id): RedirectResponse
    {
        $produk = $this->produkAtau404($id);
        $berkas = array_column($this->images->milik($id), 'image');

        // Baris product_images dan stock_logs ikut terhapus lewat ON DELETE CASCADE.
        $this->products->delete($id);
        $this->berkas->hapus($berkas);

        return redirect()->to('admin/products')
            ->with('sukses', 'Produk "' . $produk['name'] . '" dan ' . count($berkas) . ' gambarnya sudah dihapus.');
    }

    // ------------------------------------------------------------------

    private function isian(): array
    {
        return [
            'id_category' => (string) $this->request->getPost('id_category'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => str_replace(['.', ' '], '', (string) $this->request->getPost('price')),
            'stock'       => trim((string) $this->request->getPost('stock')),
            'status'      => (string) $this->request->getPost('status'),
        ];
    }

    private function aturan(): array
    {
        return [
            'id_category' => ['label' => 'Kategori', 'rules' => 'required|is_natural_no_zero|is_not_unique[categories.id_category]'],
            'name'        => ['label' => 'Nama produk', 'rules' => 'required|min_length[3]|max_length[150]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[3000]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|is_natural|less_than_equal_to[999999999]'],
            'stock'       => ['label' => 'Stok', 'rules' => 'required|is_natural|less_than_equal_to[99999]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[tersedia,tidak_tersedia]'],
        ];
    }

    /**
     * Validasi isian + aturan berkas, lalu batas jumlah gambar.
     */
    private function periksa(array $data, array $aturan, array $files, int $sudahAda): bool
    {
        $pesan = [
            'id_category' => [
                'required'           => 'Pilih kategori produk.',
                'is_natural_no_zero' => 'Pilih kategori produk.',
                'is_not_unique'      => 'Kategori yang dipilih tidak ada.',
            ],
            'price'  => ['is_natural' => 'Harga harus berupa angka bulat tanpa titik atau koma.'],
            'stock'  => ['is_natural' => 'Stok harus berupa bilangan bulat 0 atau lebih.'],
            'images' => [
                'uploaded' => 'Unggah minimal satu gambar produk.',
                'is_image' => 'Berkas harus berupa gambar.',
                'mime_in'  => 'Gambar harus berformat JPG, PNG, atau WEBP.',
                'ext_in'   => 'Gambar harus berformat JPG, PNG, atau WEBP.',
                'max_size' => 'Ukuran setiap gambar maksimal 2 MB.',
                'max_dims' => 'Ukuran gambar maksimal 4000 × 4000 piksel.',
            ],
        ];

        if (! $this->validateData($data + ['images' => ''], $aturan, $pesan)) {
            // Berkas yang melebihi upload_max_filesize di php.ini ditolak PHP sebelum sampai ke aturan max_size,
            // sehingga pesannya disamakan agar pengguna tahu penyebabnya.
            foreach ($files as $file) {
                if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                    $this->validator->setError('images', 'Ukuran setiap gambar maksimal 2 MB.');
                    break;
                }
            }

            return false;
        }

        $galat = null;
        if (count($files) > GambarProduk::MAKS_SEKALI) {
            $galat = 'Maksimal ' . GambarProduk::MAKS_SEKALI . ' gambar dalam satu kali simpan.';
        } elseif ($sudahAda + count($files) > ProductImageModel::MAKS_PER_PRODUK) {
            $galat = 'Satu produk maksimal ' . ProductImageModel::MAKS_PER_PRODUK . ' gambar. Saat ini sudah ada ' . $sudahAda . '.';
        }

        if ($galat !== null) {
            $this->validator->setError('images', $galat);

            return false;
        }

        return true;
    }

    private function catatStok(int $idProduct, int $perubahan, int $sesudah, string $catatan): void
    {
        (new StockLogModel())->insert([
            'id_product'  => $idProduct,
            'id_user'     => pengguna('id_user'),
            'change'      => $perubahan,
            'stock_after' => $sesudah,
            'note'        => $catatan,
        ]);
    }

    private function produkAtau404(int $id): array
    {
        $produk = $this->products->lengkap($id);

        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return $produk;
    }
}
