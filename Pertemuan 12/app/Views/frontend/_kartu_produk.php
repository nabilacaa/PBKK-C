<?php
/**
 * Kartu produk etalase. Dipakai ulang di Home, Produk, dan Detail lewat:
 * view('frontend/_kartu_produk', ['p' => $produk])
 *
 * $p berasal dari ProductModel::cari(): kolom products.* + category, category_slug, image (gambar utama).
 *
 * @var array<string, mixed> $p
 */
$stok = (int) $p['stock'];
?>
<article class="kartu-produk h-100">
    <a href="<?= base_url('produk/' . esc($p['slug'], 'url')) ?>" class="stretched-link" aria-label="<?= esc($p['name']) ?>"></a>
    <div class="gambar">
        <?php if ($p['image']): ?>
            <img src="<?= gambar_produk($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy">
        <?php else: ?>
            <i class="bi bi-image"></i>
        <?php endif ?>
        <?php if ($stok === 0): ?>
            <span class="label-stok habis">Stok habis</span>
        <?php elseif ($stok <= \App\Models\ProductModel::BATAS_STOK_RENDAH): ?>
            <span class="label-stok">Sisa <?= $stok ?></span>
        <?php endif ?>
    </div>
    <div class="p-3">
        <div class="small text-muted mb-1"><?= esc($p['category']) ?></div>
        <h3 class="h6 fw-semibold mb-2"><?= esc($p['name']) ?></h3>
        <div class="harga"><?= rupiah((float) $p['price']) ?></div>
    </div>
</article>
