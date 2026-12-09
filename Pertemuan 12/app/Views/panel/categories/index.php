<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => 'Kelola Kategori',
    'subjudulPanel' => 'Kategori yang masih dipakai produk tidak bisa dihapus.',
    'aksiPanel'     => '<a href="' . base_url('admin/categories/create') . '" class="btn btn-terra"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="kartu-form p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table tabel-panel align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Produk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategori as $k): ?>
                            <tr>
                                <td data-label="Kategori">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="ikon-bulat"><i class="bi <?= ikon_kategori($k['slug']) ?>"></i></span>
                                        <div>
                                            <div class="fw-semibold"><?= esc($k['name']) ?></div>
                                            <div class="small text-muted"><?= esc($k['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Deskripsi" class="text-muted small"><?= esc($k['description'] ?: '—') ?></td>
                                <td data-label="Produk" class="text-end">
                                    <a href="<?= base_url('admin/products?kategori=' . $k['id_category']) ?>" class="link-terra fw-semibold"><?= $k['jumlah_produk'] ?></a>
                                </td>
                                <td data-label="Aksi" class="text-end text-nowrap">
                                    <a href="<?= base_url('admin/categories/' . $k['id_category'] . '/edit') ?>" class="btn btn-sm btn-ikon" aria-label="Ubah <?= esc($k['name'], 'attr') ?>"><i class="bi bi-pencil"></i></a>
                                    <?php if (pengguna('role') === 'admin'): ?>
                                        <form action="<?= base_url('admin/categories/' . $k['id_category'] . '/delete') ?>" method="post" class="d-inline form-hapus"
                                              data-pesan="Hapus kategori &quot;<?= esc($k['name'], 'attr') ?>&quot;?">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-ikon text-danger" aria-label="Hapus <?= esc($k['name'], 'attr') ?>"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        <?php if ($kategori === []): ?>
                            <tr><td colspan="4" class="text-center text-muted py-5">Belum ada kategori.</td></tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?= view('panel/_konfirmasi') ?>

<?= $this->endSection() ?>
