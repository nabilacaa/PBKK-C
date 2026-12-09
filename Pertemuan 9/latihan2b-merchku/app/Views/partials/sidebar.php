<?php
$seg  = service('uri')->getSegment(2);
$menu = [
    ['admin', '', 'fa-tachometer-alt', 'Dashboard'],
    ['admin/pesanan', 'pesanan', 'fa-receipt', 'Pesanan'],
    ['admin/produk', 'produk', 'fa-tshirt', 'Produk'],
    ['admin/kategori', 'kategori', 'fa-tags', 'Kategori'],
    ['admin/pelanggan', 'pelanggan', 'fa-users', 'Pelanggan'],
];
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin') ?>">
        <div class="sidebar-brand-icon"><i class="fas fa-tshirt"></i></div>
        <div class="sidebar-brand-text mx-3"><?= esc(toko('nama')) ?></div>
    </a>
    <hr class="sidebar-divider my-0">
    <?php foreach ($menu as [$url, $s, $ikon, $label]): ?>
        <li class="nav-item <?= $seg === $s ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url($url) ?>"><i class="fas fa-fw <?= $ikon ?>"></i><span><?= $label ?></span></a>
        </li>
    <?php endforeach ?>
    <hr class="sidebar-divider">
    <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-fw fa-store"></i><span>Lihat Toko</span></a></li>
    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
</ul>
