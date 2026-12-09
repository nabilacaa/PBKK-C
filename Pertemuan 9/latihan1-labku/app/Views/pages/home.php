<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3"><?= esc(lab('lab')) ?></span>
                <h1 class="display-5 fw-bold">Cek ketersediaan alat lab sebelum praktikum.</h1>
                <p class="lead opacity-75 mb-4"><?= esc(lab('nama')) ?> mencatat seluruh alat <?= esc(lab('lab')) ?>, lengkap dengan jumlah, kondisi, dan lokasi penyimpanannya.</p>
                <a href="<?= site_url('katalog') ?>" class="btn btn-warning btn-lg me-2"><i class="fas fa-search me-1"></i> Lihat Katalog</a>
                <a href="<?= site_url('contact') ?>" class="btn btn-outline-light btn-lg">Hubungi Lab</a>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 text-center">
                    <div class="col-4"><div class="stat"><div class="fs-2 fw-bold"><?= $ringkasan['jenis'] ?></div><small>jenis alat</small></div></div>
                    <div class="col-4"><div class="stat"><div class="fs-2 fw-bold"><?= $ringkasan['unit'] ?></div><small>unit</small></div></div>
                    <div class="col-4"><div class="stat"><div class="fs-2 fw-bold"><?= count($ringkasan['per_kategori']) ?></div><small>kategori</small></div></div>
                </div>
                <p class="small mt-3 mb-0 opacity-75"><i class="far fa-clock me-1"></i> Layanan: <?= esc(lab('jamLayanan')) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 fw-bold mb-0">Alat terbaru</h2>
        <a href="<?= site_url('katalog') ?>" class="text-lab text-decoration-none">Semua alat &rarr;</a>
    </div>
    <div class="row g-4">
        <?php foreach ($terbaru as $a): ?>
            <div class="col-sm-6 col-lg-4">
                <?= view('alat/_card', ['a' => $a]) ?>
            </div>
        <?php endforeach ?>
    </div>
</section>

<?= $this->endSection() ?>
