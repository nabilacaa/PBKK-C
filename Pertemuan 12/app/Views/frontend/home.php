<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<!-- Hero -->
<section class="hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-12 col-lg-6">
                <?php if (sudah_login()): ?>
                    <span class="badge-pil mb-3"><i class="bi bi-person-check me-1"></i> Halo, <?= esc(pengguna('name')) ?> (<?= label_peran(pengguna('role')) ?>)</span>
                <?php else: ?>
                    <span class="badge-pil mb-3"><i class="bi bi-stars me-1"></i> Toko online pilihan mahasiswa</span>
                <?php endif ?>
                <h1 class="display-4 judul fw-bold mb-3">Selamat Datang di <span class="text-terra">ShopEase</span></h1>
                <p class="lead mb-4">Belanja online mudah, aman, dan nyaman.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('produk') ?>" class="btn btn-terra btn-lg">
                        Lihat Produk <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="<?= base_url('about') ?>" class="btn btn-garis btn-lg">Kenali Kami</a>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="panel-kategori">
                    <div class="fw-semibold mb-3">Belanja per kategori</div>
                    <div class="row g-3">
                        <?php foreach ($kategori as $k): ?>
                            <div class="col-6">
                                <a class="kotak-kategori" href="<?= base_url('produk?kategori=' . esc($k['slug'], 'url')) ?>">
                                    <i class="bi <?= ikon_kategori($k['slug']) ?>"></i>
                                    <span><?= esc($k['name']) ?></span>
                                </a>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <div class="small text-muted mt-3"><?= $jumlah ?> produk tersedia di katalog</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mudah, Aman, Nyaman -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center text-md-start">
            <?php
            $keunggulan = [
                ['bi-hand-index-thumb', 'Mudah', 'Cari, pilih, dan tanya produk dalam beberapa klik.'],
                ['bi-shield-check', 'Aman', 'Formulir dilindungi token CSRF dan data divalidasi di server.'],
                ['bi-emoji-smile', 'Nyaman', 'Tampilan rapi di HP, tablet, maupun laptop.'],
            ];
            ?>
            <?php foreach ($keunggulan as [$ikon, $judul, $isi]): ?>
                <div class="col-12 col-md-4">
                    <div class="kartu-fitur h-100">
                        <i class="bi <?= $ikon ?>"></i>
                        <h2 class="h5 judul fw-bold mt-3"><?= $judul ?></h2>
                        <p class="mb-0 text-muted"><?= $isi ?></p>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- Produk unggulan -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="judul fw-bold mb-1">Produk Terbaru</h2>
                <p class="text-muted mb-0">Baru masuk ke katalog ShopEase.</p>
            </div>
            <a href="<?= base_url('produk') ?>" class="link-terra fw-semibold d-none d-sm-inline">Semua produk <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3 g-lg-4">
            <?php foreach ($unggulan as $p): ?>
                <div class="col-6 col-lg-3">
                    <?= view('frontend/_kartu_produk', ['p' => $p]) ?>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- Ajakan -->
<section class="py-5">
    <div class="container">
        <div class="ajakan d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="h3 judul fw-bold mb-1">Ada yang ingin ditanyakan?</h2>
                <p class="mb-0 opacity-75">Tim ShopEase siap membantu memilih produk yang pas.</p>
            </div>
            <a href="<?= base_url('contact') ?>" class="btn btn-mustard btn-lg">Hubungi Kami</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
