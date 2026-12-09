<?php
$path = trim(service('uri')->getPath(), '/');

// Menu berbeda untuk setiap peran
$menu = match (user('role')) {
    'admin' => [
        ['admin', 'fa-tachometer-alt', 'Dashboard'],
        ['admin/mahasiswa', 'fa-user-graduate', 'Mahasiswa'],
        ['admin/dosen', 'fa-chalkboard-teacher', 'Dosen'],
        ['admin/matakuliah', 'fa-book', 'Mata Kuliah'],
        ['admin/kelas', 'fa-calendar-alt', 'Kelas dan Jadwal'],
    ],
    'dosen' => [
        ['dosen', 'fa-chalkboard', 'Jadwal Mengajar'],
    ],
    'mahasiswa' => [
        ['mahasiswa/krs', 'fa-clipboard-list', 'KRS'],
        ['mahasiswa/jadwal', 'fa-calendar-week', 'Jadwal Kuliah'],
        ['mahasiswa/khs', 'fa-chart-line', 'KHS'],
    ],
    default => [],
};

$aktif = static function (string $url) use ($path): bool {
    return $path === $url || (substr_count($url, '/') > 0 && str_starts_with($path, $url . '/'));
};
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('/') ?>">
        <div class="sidebar-brand-icon"><i class="fas fa-university"></i></div>
        <div class="sidebar-brand-text mx-3">SIAKAD</div>
    </a>
    <hr class="sidebar-divider my-0">
    <div class="sidebar-heading mt-3"><?= esc(ucfirst(user('role'))) ?></div>
    <?php foreach ($menu as [$url, $ikon, $label]): ?>
        <li class="nav-item <?= $aktif($url) ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url($url) ?>"><i class="fas fa-fw <?= $ikon ?>"></i><span><?= $label ?></span></a>
        </li>
    <?php endforeach ?>
    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
</ul>
