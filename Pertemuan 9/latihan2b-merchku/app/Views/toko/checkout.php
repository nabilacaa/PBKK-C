<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f, $d = '') => old($f, $d); ?>
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Checkout</h1>
    <form method="post" action="<?= site_url('checkout') ?>" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="total_dilihat" value="<?= $k['total'] ?>">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-4"><div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Data penerima</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nama_penerima">Nama penerima</label>
                            <input id="nama_penerima" name="nama_penerima" class="form-control<?= invalid('nama_penerima') ?>" value="<?= esc($v('nama_penerima', $akun['nama'])) ?>">
                            <?= err('nama_penerima') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="telepon">Nomor HP</label>
                            <input id="telepon" name="telepon" class="form-control<?= invalid('telepon') ?>" value="<?= esc($v('telepon', $akun['telepon'] ?? '')) ?>" placeholder="08xxxxxxxxxx">
                            <?= err('telepon') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="alamat">Alamat lengkap</label>
                            <textarea id="alamat" name="alamat" rows="3" class="form-control<?= invalid('alamat') ?>"><?= esc($v('alamat', $akun['alamat'] ?? '')) ?></textarea>
                            <?= err('alamat') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="catatan">Catatan (opsional)</label>
                            <input id="catatan" name="catatan" class="form-control<?= invalid('catatan') ?>" value="<?= esc($v('catatan')) ?>" placeholder="Contoh: ukuran L">
                            <?= err('catatan') ?>
                        </div>
                    </div>
                </div></div>
                <div class="card border-0 shadow-sm"><div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Metode pembayaran</h2>
                    <?php foreach (toko('metodeBayar') as $kode => $label): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="metode_bayar" id="m-<?= $kode ?>" value="<?= $kode ?>" <?= $v('metode_bayar', 'transfer') === $kode ? 'checked' : '' ?>>
                            <label class="form-check-label" for="m-<?= $kode ?>"><?= esc($label) ?></label>
                        </div>
                    <?php endforeach ?>
                    <?= err('metode_bayar') ?>
                    <p class="small text-muted mb-0">Petunjuk pembayaran muncul setelah pesanan dibuat. Bukti pembayaran diunggah dari halaman pesanan.</p>
                </div></div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm mb-3">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($k['items'] as $i): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= esc($i['nama']) ?> <span class="text-muted">× <?= $i['qty'] ?></span></span>
                                <span><?= rupiah($i['subtotal']) ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <?= view('toko/_ringkasan', ['k' => $k]) ?>
                <button class="btn btn-warning w-100 mt-3 fw-semibold"><i class="fas fa-lock me-1"></i> Buat Pesanan</button>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
