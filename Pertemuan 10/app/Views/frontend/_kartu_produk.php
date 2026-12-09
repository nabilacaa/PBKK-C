<?php
/**
 * Kartu produk. Dipakai ulang di Home, Produk, dan Detail lewat:
 * view('frontend/_kartu_produk', ['p' => $produk])
 *
 * @var array<string, mixed> $p
 */
$kategori = toko('kategori')[$p['kategori']][0];
?>
<article class="kartu-produk h-100">
    <a href="<?= base_url('produk/' . esc($p['slug'], 'url')) ?>" class="stretched-link" aria-label="<?= esc($p['nama']) ?>"></a>
    <div class="gambar warna-<?= esc($p['warna'], 'attr') ?>">
        <i class="bi <?= esc($p['ikon'], 'attr') ?>"></i>
        <?php if ($p['stok'] === 0): ?>
            <span class="label-stok habis">Stok habis</span>
        <?php elseif ($p['stok'] <= 5): ?>
            <span class="label-stok">Sisa <?= $p['stok'] ?></span>
        <?php endif ?>
    </div>
    <div class="p-3">
        <div class="small text-muted mb-1"><?= esc($kategori) ?></div>
        <h3 class="h6 fw-semibold mb-2"><?= esc($p['nama']) ?></h3>
        <div class="harga"><?= rupiah($p['harga']) ?></div>
    </div>
</article>
