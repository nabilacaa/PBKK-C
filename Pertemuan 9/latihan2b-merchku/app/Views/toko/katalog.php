<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<?php $url = static fn (array $ganti) => site_url('produk') . '?' . http_build_query(array_filter(array_merge(['q' => $q, 'kategori' => $kategori, 'urut' => $urut], $ganti))); ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0">Katalog<?= $q ? ': "' . esc($q) . '"' : '' ?></h1>
        <form method="get" class="d-flex gap-2">
            <input type="hidden" name="q" value="<?= esc($q) ?>">
            <input type="hidden" name="kategori" value="<?= esc($kategori) ?>">
            <select name="urut" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Urutkan">
                <option value="terbaru" <?= $urut === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                <option value="murah" <?= $urut === 'murah' ? 'selected' : '' ?>>Harga terendah</option>
                <option value="mahal" <?= $urut === 'mahal' ? 'selected' : '' ?>>Harga tertinggi</option>
            </select>
        </form>
    </div>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= $url(['kategori' => null]) ?>" class="btn btn-sm chip <?= $kategori === '' ? 'btn-toko' : 'btn-outline-secondary' ?>">Semua</a>
        <?php foreach ($daftarKat as $k): ?>
            <a href="<?= $url(['kategori' => $k['slug']]) ?>" class="btn btn-sm chip <?= $kategori === $k['slug'] ? 'btn-toko' : 'btn-outline-secondary' ?>"><?= esc($k['nama']) ?></a>
        <?php endforeach ?>
    </div>

    <?php if ($produk === []): ?>
        <div class="text-center text-muted py-5"><i class="fas fa-search fa-3x mb-3"></i><p>Produk tidak ditemukan.</p></div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($produk as $p): ?>
                <div class="col-6 col-md-4 col-lg-3"><?= view('toko/_card', ['p' => $p]) ?></div>
            <?php endforeach ?>
        </div>
        <div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
