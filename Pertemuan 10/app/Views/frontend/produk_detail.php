<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('produk') ?>">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($produk['nama']) ?></li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-12 col-md-6">
                <div class="gambar-besar warna-<?= esc($produk['warna'], 'attr') ?>">
                    <i class="bi <?= esc($produk['ikon'], 'attr') ?>"></i>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <a class="chip mb-3" href="<?= base_url('produk?kategori=' . $produk['kategori']) ?>">
                    <i class="bi <?= $kategori[1] ?> me-1"></i><?= esc($kategori[0]) ?>
                </a>
                <h1 class="judul fw-bold mb-2"><?= esc($produk['nama']) ?></h1>
                <div class="harga fs-3 mb-3"><?= rupiah($produk['harga']) ?></div>
                <p class="mb-4"><?= esc($produk['deskripsi']) ?></p>

                <?php if ($produk['stok'] > 0): ?>
                    <p class="mb-4"><i class="bi bi-check-circle text-sage me-1"></i> Stok tersedia: <?= $produk['stok'] ?> unit</p>
                <?php else: ?>
                    <p class="mb-4 text-danger"><i class="bi bi-x-circle me-1"></i> Stok sedang habis</p>
                <?php endif ?>

                <a href="<?= base_url('contact') ?>" class="btn btn-terra btn-lg">
                    <i class="bi bi-chat-dots me-1"></i> Tanyakan Produk Ini
                </a>
            </div>
        </div>
    </div>
</section>

<?php if ($serupa !== []): ?>
<section class="py-5">
    <div class="container">
        <h2 class="h4 judul fw-bold mb-4">Produk serupa</h2>
        <div class="row g-3 g-lg-4">
            <?php foreach ($serupa as $p): ?>
                <div class="col-6 col-lg-3">
                    <?= view('frontend/_kartu_produk', ['p' => $p]) ?>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<?= $this->endSection() ?>
