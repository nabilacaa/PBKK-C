<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="kepala-halaman py-5">
    <div class="container">
        <span class="badge-pil mb-3">Katalog</span>
        <h1 class="display-5 judul fw-bold">Semua Produk</h1>
        <p class="lead mb-0">Cari produk atau pilih kategori untuk mempersempit daftar.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form method="get" action="<?= base_url('produk') ?>" class="row g-2 mb-3" role="search">
            <?php if ($filter['kategori'] !== ''): ?>
                <input type="hidden" name="kategori" value="<?= esc($filter['kategori'], 'attr') ?>">
            <?php endif ?>
            <div class="col-12 col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="<?= esc($filter['q'], 'attr') ?>" class="form-control" placeholder="Cari nama atau deskripsi produk" aria-label="Kata kunci">
                </div>
            </div>
            <div class="col-8 col-md-3">
                <select name="urut" class="form-select" aria-label="Urutkan">
                    <?php foreach (\App\Models\ProductModel::URUTAN as $kunci => [, , $label]): ?>
                        <?php if ($kunci === 'stok') continue; ?>
                        <option value="<?= $kunci ?>" <?= $filter['urut'] === $kunci ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-4 col-md-2 d-grid">
                <button class="btn btn-terra" type="submit">Cari</button>
            </div>
        </form>

        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter kategori">
            <?php $q = array_filter(['q' => $filter['q'], 'urut' => $filter['urut']]); ?>
            <a href="<?= base_url('produk') . ($q ? '?' . http_build_query($q) : '') ?>" class="chip<?= $filter['kategori'] === '' ? ' aktif' : '' ?>">Semua</a>
            <?php foreach ($kategori as $k): ?>
                <a href="<?= base_url('produk?' . http_build_query($q + ['kategori' => $k['slug']])) ?>" class="chip<?= $filter['kategori'] === $k['slug'] ? ' aktif' : '' ?>">
                    <i class="bi <?= ikon_kategori($k['slug']) ?> me-1"></i><?= esc($k['name']) ?>
                </a>
            <?php endforeach ?>
        </div>

        <p class="text-muted small mb-3">
            <?= $pager->getTotal() ?> produk<?= $filter['q'] !== '' ? ' untuk "' . esc($filter['q']) . '"' : '' ?>
        </p>

        <?php if ($produk === []): ?>
            <div class="kartu-info text-center py-5">
                <i class="bi bi-search fs-1 text-terra"></i>
                <p class="mt-2 mb-0">Produk tidak ditemukan. Coba kata kunci lain.</p>
            </div>
        <?php else: ?>
            <div class="row g-3 g-lg-4">
                <?php foreach ($produk as $p): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <?= view('frontend/_kartu_produk', ['p' => $p]) ?>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
        <?php endif ?>
    </div>
</section>

<?= $this->endSection() ?>
