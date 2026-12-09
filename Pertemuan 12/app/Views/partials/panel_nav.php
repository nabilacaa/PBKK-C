<?php
/**
 * Kepala halaman panel (admin dan operator) dengan tab navigasi.
 * $panel dikirim controller untuk menandai tab aktif; $judulPanel dan $subjudulPanel diisi view.
 */
$peran = pengguna('role');
$tab   = [
    ['dashboard', halaman_peran($peran), 'bi-speedometer2', 'Dashboard'],
    ['produk', 'admin/products', 'bi-box-seam', 'Produk'],
    ['kategori', 'admin/categories', 'bi-tags', 'Kategori'],
    ['stok', 'admin/inventory', 'bi-clipboard-data', 'Stok'],
];
if ($peran === 'admin') {
    $tab[] = ['pengguna', 'admin/users', 'bi-people', 'Pengguna'];
}
?>
<section class="kepala-panel pt-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div>
                <span class="badge-peran peran-<?= esc($peran, 'attr') ?> mb-2 d-inline-block">Panel <?= label_peran($peran) ?></span>
                <h1 class="h2 judul fw-bold mb-1"><?= esc($judulPanel) ?></h1>
                <?php if (! empty($subjudulPanel)): ?>
                    <p class="text-muted mb-0"><?= esc($subjudulPanel) ?></p>
                <?php endif ?>
            </div>
            <?php if (! empty($aksiPanel)): ?>
                <div><?= $aksiPanel ?></div>
            <?php endif ?>
        </div>
        <nav class="tab-panel" aria-label="Menu panel">
            <?php foreach ($tab as [$kunci, $url, $ikon, $label]): ?>
                <a href="<?= base_url($url) ?>" class="<?= ($panel ?? '') === $kunci ? 'aktif' : '' ?>"
                   <?= ($panel ?? '') === $kunci ? 'aria-current="page"' : '' ?>><i class="bi <?= $ikon ?> me-1"></i><?= $label ?></a>
            <?php endforeach ?>
        </nav>
    </div>
</section>
