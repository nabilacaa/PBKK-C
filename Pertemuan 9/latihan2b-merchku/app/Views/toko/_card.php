<div class="card card-produk h-100 border-0 shadow-sm">
    <img src="<?= foto_produk($p['foto']) ?>" class="card-img-top" alt="<?= esc($p['nama']) ?>">
    <div class="card-body">
        <small class="text-muted"><?= esc($p['kategori']) ?></small>
        <h3 class="h6 fw-semibold mb-1"><?= esc($p['nama']) ?></h3>
        <div class="fw-bold text-toko"><?= rupiah($p['harga']) ?></div>
        <small class="<?= $p['stok'] < 1 ? 'text-danger' : ($p['stok'] <= toko('stokMenipis') ? 'text-warning' : 'text-muted') ?>">
            <?= $p['stok'] < 1 ? 'Stok habis' : ($p['stok'] <= toko('stokMenipis') ? "Sisa {$p['stok']}" : "Stok {$p['stok']}") ?>
        </small>
    </div>
    <a href="<?= site_url('produk/' . $p['slug']) ?>" class="stretched-link" aria-label="<?= esc($p['nama']) ?>"></a>
</div>
