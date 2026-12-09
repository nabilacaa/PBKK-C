<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="hero py-5">
    <div class="container d-flex flex-column flex-md-row align-items-md-center gap-4">
        <div class="monogram flex-shrink-0">LK</div>
        <div>
            <h1 class="h2 fw-bold mb-1">Tentang <?= esc(lab('nama')) ?></h1>
            <p class="mb-0 opacity-75"><?= esc(lab('tagline')) ?> untuk <?= esc(lab('lab')) ?>, <?= esc(lab('instansi')) ?>.</p>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <i class="fas fa-boxes fa-2x text-lab mb-3"></i>
                <h2 class="h6 fw-bold">Data alat terpusat</h2>
                <p class="small text-muted mb-0">Jumlah, kondisi, dan lokasi setiap alat dicatat di satu tempat sehingga mudah dicek sebelum praktikum.</p>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <i class="fas fa-tools fa-2x text-lab mb-3"></i>
                <h2 class="h6 fw-bold">Pemantauan kondisi</h2>
                <p class="small text-muted mb-0">Alat diberi status Baik, Rusak Ringan, atau Rusak Berat agar perbaikan bisa diprioritaskan.</p>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <i class="fas fa-user-shield fa-2x text-lab mb-3"></i>
                <h2 class="h6 fw-bold">Akses berjenjang</h2>
                <p class="small text-muted mb-0">Admin mengelola seluruh data dan akun, sedangkan asisten dapat menambah dan memperbarui data alat.</p>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4"><div class="card-body">
        <h2 class="h6 fw-bold">Informasi laboratorium</h2>
        <dl class="row mb-0 small">
            <dt class="col-sm-3">Laboratorium</dt><dd class="col-sm-9"><?= esc(lab('lab')) ?></dd>
            <dt class="col-sm-3">Instansi</dt><dd class="col-sm-9"><?= esc(lab('instansi')) ?></dd>
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9"><?= esc(lab('alamat')) ?></dd>
            <dt class="col-sm-3">Jam layanan</dt><dd class="col-sm-9 mb-0"><?= esc(lab('jamLayanan')) ?></dd>
        </dl>
    </div></div>
</div>

<?= $this->endSection() ?>
