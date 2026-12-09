<?php
$seg = service('uri')->getSegment(2);

// Menu sidebar. Item dengan 'role' hanya ditampilkan untuk peran tersebut.
$menu = [
    ['url' => 'admin',       'seg' => '',      'ikon' => 'fa-tachometer-alt', 'label' => 'Dashboard'],
    ['url' => 'admin/alat',  'seg' => 'alat',  'ikon' => 'fa-boxes',          'label' => 'Data Alat'],
    ['url' => 'admin/pesan', 'seg' => 'pesan', 'ikon' => 'fa-envelope',       'label' => 'Pesan Masuk'],
    ['url' => 'admin/users', 'seg' => 'users', 'ikon' => 'fa-users-cog',      'label' => 'Kelola User', 'role' => 'admin'],
];
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin') ?>">
        <div class="sidebar-brand-icon"><i class="fas fa-flask"></i></div>
        <div class="sidebar-brand-text mx-3"><?= esc(lab('nama')) ?></div>
    </a>
    <hr class="sidebar-divider my-0">

    <?php foreach ($menu as $m): ?>
        <?php if (isset($m['role']) && user('role') !== $m['role']) continue; ?>
        <li class="nav-item <?= $seg === $m['seg'] ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url($m['url']) ?>">
                <i class="fas fa-fw <?= $m['ikon'] ?>"></i><span><?= $m['label'] ?></span>
            </a>
        </li>
    <?php endforeach ?>

    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-fw fa-globe"></i><span>Lihat Situs</span></a>
    </li>
    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
