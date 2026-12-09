<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?php
$aksi = '<a href="' . base_url('admin/products/' . $produk['id_product'] . '/edit') . '" class="btn btn-terra"><i class="bi bi-pencil me-1"></i>Ubah</a>';
if ($produk['status'] === 'tersedia') {
    $aksi .= ' <a href="' . base_url('produk/' . esc($produk['slug'], 'url')) . '" class="btn btn-garis" target="_blank" rel="noopener">Lihat di etalase</a>';
}
?>
<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => $produk['name'],
    'subjudulPanel' => $produk['category'] . ' · /produk/' . $produk['slug'],
    'aksiPanel'     => $aksi,
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="gambar-besar mb-3">
                    <?php if ($gambar !== []): ?>
                        <img src="<?= gambar_produk($gambar[0]['image']) ?>" alt="<?= esc($produk['name']) ?>" id="gambarUtama">
                    <?php else: ?>
                        <i class="bi bi-image"></i>
                    <?php endif ?>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($gambar as $i => $g): ?>
                        <button type="button" class="thumb<?= $i === 0 ? ' aktif' : '' ?>" data-src="<?= gambar_produk($g['image']) ?>" aria-label="Gambar <?= $i + 1 ?>">
                            <img src="<?= gambar_produk($g['image']) ?>" alt="">
                        </button>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="kartu-form mb-4">
                    <dl class="row mb-0 daftar-data">
                        <dt class="col-5 col-sm-4">Harga</dt><dd class="col-7 col-sm-8 harga"><?= rupiah((float) $produk['price']) ?></dd>
                        <dt class="col-5 col-sm-4">Stok</dt><dd class="col-7 col-sm-8"><span class="angka-stok <?= kelas_stok((int) $produk['stock']) ?>"><?= $produk['stock'] ?> unit</span></dd>
                        <dt class="col-5 col-sm-4">Status</dt><dd class="col-7 col-sm-8"><span class="badge-status status-<?= $produk['status'] ?>"><?= label_status($produk['status']) ?></span></dd>
                        <dt class="col-5 col-sm-4">Kategori</dt><dd class="col-7 col-sm-8"><?= esc($produk['category']) ?></dd>
                        <dt class="col-5 col-sm-4">Gambar</dt><dd class="col-7 col-sm-8"><?= count($gambar) ?> berkas</dd>
                        <dt class="col-5 col-sm-4">Ditambahkan</dt><dd class="col-7 col-sm-8"><?= date('d-m-Y H:i', strtotime($produk['created_at'])) ?></dd>
                        <dt class="col-5 col-sm-4">Diperbarui</dt><dd class="col-7 col-sm-8"><?= date('d-m-Y H:i', strtotime($produk['updated_at'])) ?></dd>
                    </dl>
                    <hr>
                    <div class="small text-muted mb-1">Deskripsi</div>
                    <p class="mb-0"><?= $produk['description'] ? nl2br(esc($produk['description'])) : '<span class="text-muted">—</span>' ?></p>
                </div>
                <div class="kartu-form">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0">Riwayat stok</h2>
                        <a href="<?= base_url('admin/inventory') ?>" class="small link-terra fw-semibold">Ubah stok</a>
                    </div>
                    <?= view('panel/inventory/_riwayat', ['riwayat' => $riwayat]) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    document.querySelectorAll('.thumb').forEach((t) => t.addEventListener('click', () => {
        document.getElementById('gambarUtama').src = t.dataset.src;
        document.querySelectorAll('.thumb').forEach((x) => x.classList.toggle('aktif', x === t));
    }));
</script>
<?= $this->endSection() ?>
