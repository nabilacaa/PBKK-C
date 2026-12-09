<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="kepala-halaman py-5">
    <div class="container">
        <span class="badge-pil mb-3">Katalog</span>
        <h1 class="display-5 judul fw-bold">Semua Produk</h1>
        <p class="lead mb-0">Pilih kategori untuk mempersempit daftar.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter kategori">
            <a href="<?= base_url('produk') ?>" class="chip<?= $kategoriAktif === '' ? ' aktif' : '' ?>">Semua</a>
            <?php foreach ($kategori as $slug => [$nama, $ikon]): ?>
                <a href="<?= base_url('produk?kategori=' . $slug) ?>" class="chip<?= $kategoriAktif === $slug ? ' aktif' : '' ?>">
                    <i class="bi <?= $ikon ?> me-1"></i><?= esc($nama) ?>
                </a>
            <?php endforeach ?>
        </div>

        <p class="text-muted small mb-3">Menampilkan <?= count($produk) ?> produk</p>

        <div class="row g-3 g-lg-4">
            <?php foreach ($produk as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <?= view('frontend/_kartu_produk', ['p' => $p]) ?>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
