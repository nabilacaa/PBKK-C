<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= site_url('produk') ?>">Katalog</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('produk?kategori=' . $p['kategori_slug']) ?>"><?= esc($p['kategori']) ?></a></li>
        <li class="breadcrumb-item active"><?= esc($p['nama']) ?></li>
    </ol></nav>
    <div class="row g-4">
        <div class="col-md-6"><img src="<?= foto_produk($p['foto']) ?>" class="img-fluid rounded-3 shadow-sm w-100" alt="<?= esc($p['nama']) ?>"></div>
        <div class="col-md-6">
            <h1 class="h3 fw-bold"><?= esc($p['nama']) ?></h1>
            <div class="h4 text-toko fw-bold mb-3"><?= rupiah($p['harga']) ?></div>
            <p><?= nl2br(esc($p['deskripsi'] ?? '')) ?></p>
            <?php if ($p['stok'] < 1): ?>
                <div class="alert alert-secondary">Stok sedang habis.</div>
            <?php else: ?>
                <p class="small text-muted mb-2">Stok tersedia: <?= $p['stok'] ?></p>
                <form method="post" action="<?= site_url('keranjang/tambah') ?>" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                    <!-- jumlah dibatasi stok di browser, dan diperiksa lagi di server -->
                    <input type="number" name="qty" value="1" min="1" max="<?= $p['stok'] ?>" class="form-control qty-input" aria-label="Jumlah">
                    <button class="btn btn-toko"><i class="fas fa-cart-plus me-1"></i> Tambah ke Keranjang</button>
                </form>
            <?php endif ?>
        </div>
    </div>

    <?php if ($serupa): ?>
        <h2 class="h5 fw-bold mt-5 mb-3">Produk serupa</h2>
        <div class="row g-4">
            <?php foreach ($serupa as $s): ?>
                <div class="col-6 col-md-3"><?= view('toko/_card', ['p' => $s]) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
