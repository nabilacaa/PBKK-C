<?php
/**
 * Navbar. $halaman dikirim controller agar menu yang sedang dibuka diberi kelas active.
 */
$halaman ??= null;
$menu = [
    ['home',    '',        'Home'],
    ['produk',  'produk',  'Produk'],
    ['about',   'about',   'About'],
    ['contact', 'contact', 'Contact'],
];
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
            <ul class="navbar-nav ms-auto gap-lg-2">
                <?php foreach ($menu as [$kunci, $url, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= menu_aktif($kunci, $halaman) ?>" href="<?= base_url($url) ?>"
                           <?= $kunci === $halaman ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</nav>
