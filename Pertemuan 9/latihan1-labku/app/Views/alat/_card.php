<div class="card card-alat h-100 border-0 shadow-sm">
    <img src="<?= foto_alat($a['foto']) ?>" class="card-img-top" alt="<?= esc($a['nama']) ?>">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <small class="text-muted"><?= esc($a['kode']) ?> · <?= esc($a['kategori']) ?></small>
            <?= badge_kondisi($a['kondisi']) ?>
        </div>
        <h3 class="h6 fw-semibold mb-1"><?= esc($a['nama']) ?></h3>
        <p class="small text-muted mb-0"><?= esc($a['jumlah']) ?> unit · <?= esc($a['lokasi'] ?: '-') ?></p>
    </div>
    <a href="<?= site_url('alat/' . $a['slug']) ?>" class="stretched-link" aria-label="Detail <?= esc($a['nama']) ?>"></a>
</div>
