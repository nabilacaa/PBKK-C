<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('produk') ?>">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($produk['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">
            <div class="col-12 col-md-6">
                <?php $utama = $gambar[0]['image'] ?? null; ?>
                <div class="gambar-besar">
                    <?php if ($utama): ?>
                        <img src="<?= gambar_produk($utama) ?>" alt="<?= esc($produk['name']) ?>" id="gambarUtama">
                    <?php else: ?>
                        <i class="bi bi-image"></i>
                    <?php endif ?>
                </div>
                <?php if (count($gambar) > 1): ?>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <?php foreach ($gambar as $i => $g): ?>
                            <button type="button" class="thumb<?= $i === 0 ? ' aktif' : '' ?>" data-src="<?= gambar_produk($g['image']) ?>" aria-label="Gambar <?= $i + 1 ?>">
                                <img src="<?= gambar_produk($g['image']) ?>" alt="">
                            </button>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </div>
            <div class="col-12 col-md-6">
                <a class="chip mb-3" href="<?= base_url('produk?kategori=' . esc($produk['category_slug'], 'url')) ?>">
                    <i class="bi <?= ikon_kategori($produk['category_slug']) ?> me-1"></i><?= esc($produk['category']) ?>
                </a>
                <h1 class="judul fw-bold mb-2"><?= esc($produk['name']) ?></h1>
                <div class="harga fs-3 mb-3"><?= rupiah((float) $produk['price']) ?></div>
                <p class="mb-4"><?= nl2br(esc($produk['description'])) ?></p>

                <?php if ((int) $produk['stock'] > 0): ?>
                    <p class="mb-4"><i class="bi bi-check-circle text-sage me-1"></i> Stok tersedia: <?= $produk['stock'] ?> unit</p>
                <?php else: ?>
                    <p class="mb-4 text-danger"><i class="bi bi-x-circle me-1"></i> Stok sedang habis</p>
                <?php endif ?>

                <a href="<?= base_url('contact') ?>" class="btn btn-terra btn-lg">
                    <i class="bi bi-chat-dots me-1"></i> Tanyakan Produk Ini
                </a>
            </div>
        </div>
    </div>
</section>

<?php if ($serupa !== []): ?>
<section class="py-5">
    <div class="container">
        <h2 class="h4 judul fw-bold mb-4">Produk serupa</h2>
        <div class="row g-3 g-lg-4">
            <?php foreach ($serupa as $p): ?>
                <div class="col-6 col-lg-3">
                    <?= view('frontend/_kartu_produk', ['p' => $p]) ?>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    // Klik thumbnail untuk mengganti gambar utama.
    document.querySelectorAll('.thumb').forEach((t) => t.addEventListener('click', () => {
        document.getElementById('gambarUtama').src = t.dataset.src;
        document.querySelectorAll('.thumb').forEach((x) => x.classList.toggle('aktif', x === t));
    }));
</script>
<?= $this->endSection() ?>
