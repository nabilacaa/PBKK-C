<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<section class="hero py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3">Gratis ongkir mulai <?= rupiah(toko('gratisOngkir')) ?></span>
                <h1 class="display-5 fw-bold">Merchandise kampus untuk dipakai setiap hari.</h1>
                <p class="lead opacity-75">Kaos, hoodie, totebag, dan aksesoris dengan desain mahasiswa. Pesan sekarang, bayar lewat transfer, dan pantau statusnya dari akunmu.</p>
                <a href="<?= site_url('produk') ?>" class="btn btn-warning btn-lg">Belanja Sekarang</a>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <img src="<?= base_url('uploads/produk/seed-hoodie-maroon.png') ?>" class="img-fluid rounded-4 shadow" alt="">
            </div>
        </div>
    </div>
</section>

<section class="container py-4">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <?php foreach ($kategori as $k): ?>
            <a href="<?= site_url('produk?kategori=' . $k['slug']) ?>" class="btn btn-outline-secondary btn-sm chip"><?= esc($k['nama']) ?> <span class="text-muted">(<?= $k['jumlah'] ?>)</span></a>
        <?php endforeach ?>
    </div>
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 fw-bold mb-0">Produk terbaru</h2>
        <a href="<?= site_url('produk') ?>" class="text-toko text-decoration-none">Lihat semua &rarr;</a>
    </div>
    <div class="row g-4">
        <?php foreach ($terbaru as $p): ?>
            <div class="col-6 col-md-4 col-lg-3"><?= view('toko/_card', ['p' => $p]) ?></div>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
