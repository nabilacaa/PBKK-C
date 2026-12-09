<?php
/**
 * Halaman 404 ShopEase.
 *
 * File ini dirender oleh exception handler, bukan oleh controller, sehingga
 * helper dari BaseController belum tentu dimuat dan $this->extend() tidak tersedia.
 * Karena itu helper dimuat manual, lalu navbar dan footer dipanggil dengan view().
 */
helper(['url', 'toko']);

$pesan = (ENVIRONMENT !== 'production' && isset($message) && $message !== '')
    ? $message
    : 'Halaman yang kamu cari tidak ada atau sudah dipindahkan.';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman Tidak Ditemukan | ShopEase</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">

    <?= view('partials/navbar', ['halaman' => null]) ?>

    <main class="flex-grow-1 d-flex align-items-center">
        <div class="container py-5 text-center">
            <div class="angka-404 judul">4<i class="bi bi-bag-x"></i>4</div>
            <h1 class="h2 judul fw-bold mt-3">Halaman tidak ditemukan</h1>
            <p class="text-muted mb-4"><?= esc($pesan) ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="<?= base_url() ?>" class="btn btn-terra"><i class="bi bi-house me-1"></i> Kembali ke Home</a>
                <a href="<?= base_url('produk') ?>" class="btn btn-garis">Lihat Produk</a>
            </div>
        </div>
    </main>

    <?= view('partials/footer') ?>

    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
