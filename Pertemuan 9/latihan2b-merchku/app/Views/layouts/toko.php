<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Beranda') ?> · <?= esc(toko('nama')) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/toko.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<?php $jml = (new \App\Libraries\Keranjang())->jumlahBarang(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-toko sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="fas fa-tshirt me-2 text-warning"></i><?= esc(toko('nama')) ?></a>
        <a href="<?= site_url('keranjang') ?>" class="btn btn-outline-light btn-sm position-relative d-lg-none ms-auto me-2">
            <i class="fas fa-shopping-cart"></i>
            <?php if ($jml): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark"><?= $jml ?></span><?php endif ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <form class="d-flex my-2 my-lg-0 mx-lg-4 flex-grow-1" action="<?= site_url('produk') ?>" method="get" role="search">
                <input class="form-control form-control-sm" type="search" name="q" placeholder="Cari kaos, hoodie, tumbler…" value="<?= esc(service('request')->getGet('q') ?? '') ?>">
            </form>
            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('produk') ?>">Katalog</a></li>
                <li class="nav-item d-none d-lg-block">
                    <a class="nav-link position-relative" href="<?= site_url('keranjang') ?>"><i class="fas fa-shopping-cart"></i> Keranjang
                        <?php if ($jml): ?><span class="badge rounded-pill bg-warning text-dark"><?= $jml ?></span><?php endif ?></a>
                </li>
                <?php if (user('role') === 'pelanggan'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('pesanan') ?>">Pesanan Saya</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="fas fa-user-circle"></i> <?= esc(user('nama')) ?></a>
                        <ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li></ul>
                    </li>
                <?php elseif (user('role') === 'admin'): ?>
                    <li class="nav-item"><a class="btn btn-sm btn-warning ms-lg-2" href="<?= site_url('admin') ?>">Panel Admin</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-warning ms-lg-2" href="<?= site_url('daftar') ?>">Daftar</a></li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?php if (session('success') || session('error')): ?>
        <div class="container mt-3"><?= view('partials/flash') ?></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="bg-dark text-white-50 py-4 mt-5 small">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div><span class="text-white fw-semibold"><?= esc(toko('nama')) ?></span> — <?= esc(toko('tagline')) ?></div>
        <div>Ongkir <?= rupiah(toko('ongkir')) ?>, gratis untuk belanja minimal <?= rupiah(toko('gratisOngkir')) ?></div>
    </div>
</footer>
<script src="<?= base_url('assets/bootstrap5/bootstrap.bundle.min.js') ?>"></script>
<script>
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
