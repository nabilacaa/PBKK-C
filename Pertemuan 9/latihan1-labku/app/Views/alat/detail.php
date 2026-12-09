<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('katalog') ?>">Katalog</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('katalog?kategori=' . urlencode($alat['kategori'])) ?>"><?= esc($alat['kategori']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($alat['nama']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-5">
            <img src="<?= foto_alat($alat['foto']) ?>" class="img-fluid rounded shadow-sm w-100" alt="<?= esc($alat['nama']) ?>">
        </div>
        <div class="col-md-7">
            <small class="text-muted"><?= esc($alat['kode']) ?></small>
            <h1 class="h3 fw-bold"><?= esc($alat['nama']) ?></h1>
            <div class="mb-3"><?= badge_kondisi($alat['kondisi']) ?></div>
            <table class="table table-sm bg-white">
                <tr><th class="w-25">Kategori</th><td><?= esc($alat['kategori']) ?></td></tr>
                <tr><th>Merek</th><td><?= esc($alat['merek'] ?: '-') ?></td></tr>
                <tr><th>Jumlah</th><td><?= esc($alat['jumlah']) ?> unit</td></tr>
                <tr><th>Lokasi</th><td><?= esc($alat['lokasi'] ?: '-') ?></td></tr>
                <tr><th>Diperbarui</th><td><?= tanggal($alat['updated_at']) ?></td></tr>
            </table>
            <p><?= nl2br(esc($alat['deskripsi'] ?? '')) ?></p>
            <a href="<?= site_url('contact') ?>" class="btn btn-lab"><i class="fas fa-envelope me-1"></i> Tanya ketersediaan</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
