<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="page-head py-4 mb-4">
    <div class="container">
        <h1 class="h3 fw-bold mb-1">Katalog Alat</h1>
        <p class="text-muted mb-0">Cari alat berdasarkan nama, kode, atau merek, lalu saring per kategori.</p>
    </div>
</div>

<div class="container">
    <form class="row g-2 mb-3" method="get" action="<?= site_url('katalog') ?>">
        <div class="col-md-6">
            <input type="search" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Contoh: arduino, LAB-003, TP-Link">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                <?php foreach (lab('kategori') as $k): ?>
                    <option value="<?= esc($k) ?>" <?= $k === $kategori ? 'selected' : '' ?>><?= esc($k) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-lab"><i class="fas fa-search me-1"></i> Cari</button>
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= site_url('katalog') ?>" class="btn btn-sm <?= $kategori === '' ? 'btn-lab' : 'btn-outline-secondary' ?>">Semua</a>
        <?php foreach (lab('kategori') as $k): ?>
            <a href="<?= site_url('katalog?kategori=' . urlencode($k)) ?>" class="btn btn-sm <?= $k === $kategori ? 'btn-lab' : 'btn-outline-secondary' ?>"><?= esc($k) ?></a>
        <?php endforeach ?>
    </div>

    <?php if ($alat === []): ?>
        <div class="text-center text-muted py-5">
            <i class="fas fa-box-open fa-3x mb-3"></i>
            <p class="mb-0">Tidak ada alat yang cocok dengan pencarian.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($alat as $a): ?>
                <div class="col-sm-6 col-lg-4"><?= view('alat/_card', ['a' => $a]) ?></div>
            <?php endforeach ?>
        </div>
        <div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
    <?php endif ?>
</div>

<?= $this->endSection() ?>
