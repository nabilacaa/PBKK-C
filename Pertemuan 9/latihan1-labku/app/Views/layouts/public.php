<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Beranda') ?> · <?= esc(lab('nama')) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/public.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<?php $seg = service('uri')->getSegment(1); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-lab sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="fas fa-flask me-2"></i><?= esc(lab('nama')) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= $seg === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= in_array($seg, ['katalog', 'alat'], true) ? 'active' : '' ?>" href="<?= site_url('katalog') ?>">Katalog</a></li>
                <li class="nav-item"><a class="nav-link <?= $seg === 'about' ? 'active' : '' ?>" href="<?= site_url('about') ?>">Tentang</a></li>
                <li class="nav-item"><a class="nav-link <?= $seg === 'contact' ? 'active' : '' ?>" href="<?= site_url('contact') ?>">Kontak</a></li>
                <li class="nav-item ms-lg-2">
                    <?php if (user()): ?>
                        <a class="btn btn-sm btn-warning mt-1" href="<?= site_url('admin') ?>"><i class="fas fa-tachometer-alt me-1"></i>Panel Admin</a>
                    <?php else: ?>
                        <a class="btn btn-sm btn-outline-light mt-1" href="<?= site_url('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Masuk</a>
                    <?php endif ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<footer class="bg-dark text-white-50 py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small">
        <div>
            <div class="text-white fw-semibold"><?= esc(lab('lab')) ?></div>
            <?= esc(lab('instansi')) ?> · <?= esc(lab('alamat')) ?>
        </div>
        <div class="text-md-end">
            <?= esc(lab('email')) ?> · <?= esc(lab('telepon')) ?><br>
            &copy; <?= date('Y') ?> <?= esc(lab('nama')) ?> — <?= esc(lab('tagline')) ?>
        </div>
    </div>
</footer>

<script src="<?= base_url('assets/bootstrap5/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
