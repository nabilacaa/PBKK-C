<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => 'Kelola Produk',
    'subjudulPanel' => 'Tambah, ubah, dan cari produk ShopEase.',
    'aksiPanel'     => '<a href="' . base_url('admin/products/create') . '" class="btn btn-terra"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <!-- Product Search: semua filter dikirim lewat GET, jadi hasilnya bisa dibagikan sebagai tautan -->
        <form method="get" action="<?= base_url('admin/products') ?>" class="kartu-form p-3 mb-4" role="search">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="q" class="form-label small mb-1">Kata kunci</label>
                    <input type="search" id="q" name="q" value="<?= esc($filter['q'], 'attr') ?>" class="form-control" placeholder="Nama atau deskripsi">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="kategori" class="form-label small mb-1">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select">
                        <option value="">Semua</option>
                        <?php foreach ($kategori as $id => $nama): ?>
                            <option value="<?= $id ?>" <?= $filter['kategori'] === (string) $id ? 'selected' : '' ?>><?= esc($nama) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="status" class="form-label small mb-1">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua</option>
                        <?php foreach (\App\Models\ProductModel::STATUS as $s): ?>
                            <option value="<?= $s ?>" <?= $filter['status'] === $s ? 'selected' : '' ?>><?= label_status($s) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="urut" class="form-label small mb-1">Urutkan</label>
                    <select id="urut" name="urut" class="form-select">
                        <?php foreach (\App\Models\ProductModel::URUTAN as $kunci => [, , $label]): ?>
                            <option value="<?= $kunci ?>" <?= $filter['urut'] === $kunci ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-terra flex-grow-1">Cari</button>
                    <a href="<?= base_url('admin/products') ?>" class="btn btn-garis" aria-label="Reset filter"><i class="bi bi-x-lg"></i></a>
                </div>
            </div>
        </form>

        <div class="kartu-form p-0 overflow-hidden">
            <div class="d-flex justify-content-between align-items-center p-3 p-lg-4 border-bottom">
                <h2 class="h5 judul fw-bold mb-0">Daftar produk</h2>
                <span class="small text-muted"><?= $pager->getTotal() ?> produk</span>
            </div>
            <div class="table-responsive">
                <table class="table tabel-panel align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Stok</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produk as $p): ?>
                            <tr>
                                <td data-label="Produk">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if ($p['image']): ?>
                                            <img src="<?= gambar_produk($p['image']) ?>" alt="" class="thumb-kecil">
                                        <?php else: ?>
                                            <span class="thumb-kecil d-grid place-center"><i class="bi bi-image"></i></span>
                                        <?php endif ?>
                                        <div class="min-w-0">
                                            <a href="<?= base_url('admin/products/' . $p['id_product']) ?>" class="fw-semibold link-kopi"><?= esc($p['name']) ?></a>
                                            <div class="small text-muted text-truncate">/<?= esc($p['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Kategori"><?= esc($p['category']) ?></td>
                                <td data-label="Harga" class="text-end"><?= rupiah((float) $p['price']) ?></td>
                                <td data-label="Stok" class="text-end"><span class="angka-stok <?= kelas_stok((int) $p['stock']) ?>"><?= $p['stock'] ?></span></td>
                                <td data-label="Status"><span class="badge-status status-<?= $p['status'] ?>"><?= label_status($p['status']) ?></span></td>
                                <td data-label="Aksi" class="text-end text-nowrap">
                                    <a href="<?= base_url('admin/products/' . $p['id_product']) ?>" class="btn btn-sm btn-ikon" title="Detail" aria-label="Detail <?= esc($p['name'], 'attr') ?>"><i class="bi bi-eye"></i></a>
                                    <a href="<?= base_url('admin/products/' . $p['id_product'] . '/edit') ?>" class="btn btn-sm btn-ikon" title="Ubah" aria-label="Ubah <?= esc($p['name'], 'attr') ?>"><i class="bi bi-pencil"></i></a>
                                    <?php if (pengguna('role') === 'admin'): ?>
                                        <form action="<?= base_url('admin/products/' . $p['id_product'] . '/delete') ?>" method="post" class="d-inline form-hapus"
                                              data-pesan="Hapus produk &quot;<?= esc($p['name'], 'attr') ?>&quot; beserta semua gambarnya?">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-ikon text-danger" title="Hapus" aria-label="Hapus <?= esc($p['name'], 'attr') ?>"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        <?php if ($produk === []): ?>
                            <tr><td colspan="6" class="text-center text-muted py-5">Tidak ada produk yang cocok dengan filter.</td></tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
    </div>
</section>

<?= view('panel/_konfirmasi') ?>

<?= $this->endSection() ?>
