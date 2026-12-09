<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => 'Dashboard ' . label_peran(pengguna('role')),
    'subjudulPanel' => 'Ringkasan katalog dan stok ShopEase.',
    'aksiPanel'     => '<a href="' . base_url('admin/products/create') . '" class="btn btn-terra"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <?php
        $kartu = [
            ['Produk', (int) $stat['total'], 'bi-box-seam', 'admin/products'],
            ['Kategori', $kategori, 'bi-tags', 'admin/categories'],
            ['Tersedia', (int) $stat['tersedia'], 'bi-eye', 'admin/products?status=tersedia'],
            ['Tidak tersedia', (int) $stat['tidak_tersedia'], 'bi-eye-slash', 'admin/products?status=tidak_tersedia'],
            ['Stok rendah (1–5)', (int) $stat['rendah'], 'bi-exclamation-diamond', 'admin/inventory?tab=rendah'],
            ['Stok habis', (int) $stat['habis'], 'bi-x-octagon', 'admin/inventory?tab=habis'],
            ['Unit di gudang', number_format($stat['unit'], 0, ',', '.'), 'bi-stack', 'admin/inventory'],
            ['Nilai persediaan', rupiah($stat['nilai']), 'bi-cash-stack', 'admin/inventory'],
        ];
        ?>
        <div class="row g-3 mb-4">
            <?php foreach ($kartu as [$label, $angka, $ikon, $url]): ?>
                <div class="col-6 col-lg-3">
                    <a href="<?= base_url($url) ?>" class="kartu-angka">
                        <i class="bi <?= $ikon ?>"></i>
                        <div class="angka"><?= $angka ?></div>
                        <div class="small"><?= $label ?></div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="kartu-form h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 judul fw-bold mb-0">Perlu diperhatikan</h2>
                        <a href="<?= base_url('admin/inventory?tab=rendah') ?>" class="small link-terra fw-semibold">Lihat stok</a>
                    </div>
                    <?php $perlu = array_merge($habis, $perhatian); ?>
                    <?php if ($perlu === []): ?>
                        <p class="text-muted mb-0">Semua stok aman.</p>
                    <?php else: ?>
                        <ul class="list-unstyled d-grid gap-2 mb-0 daftar-perlu">
                            <?php foreach ($perlu as $p): ?>
                                <li class="d-flex align-items-center gap-3">
                                    <img src="<?= gambar_produk($p['image']) ?>" alt="" class="thumb-kecil">
                                    <a href="<?= base_url('admin/products/' . $p['id_product']) ?>" class="flex-grow-1 text-truncate link-kopi"><?= esc($p['name']) ?></a>
                                    <span class="angka-stok <?= kelas_stok((int) $p['stock']) ?>"><?= (int) $p['stock'] === 0 ? 'Habis' : 'Sisa ' . $p['stock'] ?></span>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="kartu-form h-100">
                    <h2 class="h5 judul fw-bold mb-3">Produk per kategori</h2>
                    <?php $maks = max(array_merge([1], array_map(static fn ($k) => (int) $k['produk'], $perKategori))); ?>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <?php foreach ($perKategori as $k): ?>
                            <li>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold"><?= esc($k['name']) ?></span>
                                    <span class="text-muted"><?= $k['produk'] ?> produk · <?= $k['unit'] ?> unit</span>
                                </div>
                                <div class="batang"><span style="width: <?= round((int) $k['produk'] / $maks * 100) ?>%"></span></div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="kartu-form h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 judul fw-bold mb-0">Produk terbaru</h2>
                        <a href="<?= base_url('admin/products') ?>" class="small link-terra fw-semibold">Semua produk</a>
                    </div>
                    <div class="row g-3">
                        <?php foreach ($terbaru as $p): ?>
                            <div class="col-6 col-md-3">
                                <a href="<?= base_url('admin/products/' . $p['id_product']) ?>" class="produk-mini">
                                    <img src="<?= gambar_produk($p['image']) ?>" alt="">
                                    <span class="d-block small fw-semibold text-truncate mt-2"><?= esc($p['name']) ?></span>
                                    <span class="d-block small text-terra"><?= rupiah((float) $p['price']) ?></span>
                                </a>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="kartu-form h-100">
                    <h2 class="h5 judul fw-bold mb-3">Riwayat stok terakhir</h2>
                    <?= view('panel/inventory/_riwayat', ['riwayat' => $riwayat]) ?>
                </div>
            </div>

            <?php if ($akun !== null): ?>
                <div class="col-12">
                    <div class="kartu-info d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <div class="fw-bold">Akun pengguna</div>
                            <div class="small text-muted">
                                <?= $akun['customer'] ?> customer · <?= $akun['operator'] ?> operator · <?= $akun['admin'] ?> admin
                            </div>
                        </div>
                        <a href="<?= base_url('admin/users') ?>" class="btn btn-garis btn-sm">Kelola Pengguna</a>
                    </div>
                </div>
            <?php endif ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
