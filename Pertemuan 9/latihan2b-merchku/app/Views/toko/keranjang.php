<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Keranjang</h1>
    <?php foreach ($k['catatan'] as $c): ?>
        <div class="alert alert-warning py-2"><?= esc($c) ?></div>
    <?php endforeach ?>

    <?php if ($k['items'] === []): ?>
        <div class="text-center text-muted py-5">
            <i class="fas fa-shopping-basket fa-3x mb-3"></i>
            <p>Keranjang masih kosong.</p>
            <a href="<?= site_url('produk') ?>" class="btn btn-toko">Mulai belanja</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <form method="post" action="<?= site_url('keranjang/ubah') ?>" id="form-keranjang">
                    <?= csrf_field() ?>
                    <div class="card border-0 shadow-sm">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($k['items'] as $i): ?>
                                <li class="list-group-item d-flex gap-3 align-items-center py-3">
                                    <img src="<?= foto_produk($i['foto']) ?>" width="80" height="60" class="rounded object-fit-cover" alt="">
                                    <div class="flex-grow-1">
                                        <a href="<?= site_url('produk/' . $i['slug']) ?>" class="fw-semibold text-decoration-none text-dark"><?= esc($i['nama']) ?></a>
                                        <div class="small text-muted"><?= rupiah($i['harga']) ?> · stok <?= $i['stok'] ?></div>
                                    </div>
                                    <input type="number" name="qty[<?= $i['id'] ?>]" value="<?= $i['qty'] ?>" min="0" max="<?= $i['stok'] ?>" class="form-control form-control-sm qty-input" aria-label="Jumlah">
                                    <div class="fw-semibold text-end" style="min-width: 110px"><?= rupiah($i['subtotal']) ?></div>
                                    <button class="btn btn-sm btn-link text-danger" formaction="<?= site_url('keranjang/hapus/' . $i['id']) ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                </li>
                            <?php endforeach ?>
                        </ul>
                        <div class="card-body text-end">
                            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-sync-alt me-1"></i> Perbarui jumlah</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <?= view('toko/_ringkasan', ['k' => $k]) ?>
                <a href="<?= site_url('checkout') ?>" class="btn btn-warning w-100 mt-3 fw-semibold">Lanjut ke Checkout</a>
                <?php if (! user()): ?><p class="small text-muted mt-2 mb-0">Anda akan diminta masuk terlebih dahulu. Isi keranjang tetap tersimpan.</p><?php endif ?>
            </div>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
