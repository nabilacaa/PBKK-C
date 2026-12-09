<?php
/**
 * Navbar. $halaman dikirim controller agar menu yang sedang dibuka diberi kelas active.
 * Bagian kanan berubah sesuai status login: tamu melihat Masuk/Daftar,
 * pengguna yang login melihat nama, peran, dan menu akun.
 */
helper('auth');
$halaman ??= null;
$menu = [
    ['home',    '',        'Home'],
    ['produk',  'produk',  'Produk'],
    ['about',   'about',   'About'],
    ['contact', 'contact', 'Contact'],
];
$peran = pengguna('role');
?>
<div class="pita-info small text-center py-1">
    <i class="bi bi-truck me-1"></i> Gratis ongkir untuk belanja di atas Rp300.000 se-Surabaya
</div>
<nav class="navbar navbar-expand-lg sticky-top navbar-toko">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url() ?>">
            <span class="logo-kotak"><i class="bi bi-bag-check-fill"></i></span>
            <span>Shop<span class="text-terra">Ease</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">
                <?php foreach ($menu as [$kunci, $url, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= menu_aktif($kunci, $halaman) ?>" href="<?= base_url($url) ?>"
                           <?= $kunci === $halaman ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                <?php endforeach ?>

                <?php if (! sudah_login()): ?>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0 d-flex gap-2">
                        <a class="btn btn-garis btn-sm px-3" href="<?= base_url('login') ?>">Masuk</a>
                        <a class="btn btn-terra btn-sm px-3" href="<?= base_url('register') ?>">Daftar</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item dropdown ms-lg-2 mt-2 mt-lg-0">
                        <button class="btn akun-toggle dropdown-toggle d-flex align-items-center gap-2" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar"><?= esc(inisial(pengguna('name'))) ?></span>
                            <span class="text-start lh-sm">
                                <span class="d-block fw-semibold nama-akun"><?= esc(pengguna('name')) ?></span>
                                <span class="d-block small text-muted"><?= label_peran($peran) ?></span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <?php if ($peran === 'admin' || $peran === 'operator'): ?>
                                <li><a class="dropdown-item" href="<?= base_url(halaman_peran($peran)) ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <?php endif ?>
                            <li><a class="dropdown-item" href="<?= base_url('profil') ?>"><i class="bi bi-person-circle me-2"></i>Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <!-- Logout lewat POST + token CSRF, bukan tautan GET -->
                                <form action="<?= base_url('logout') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>
