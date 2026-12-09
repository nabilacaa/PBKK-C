<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0"><?= esc($p['kode']) ?></h1>
            <small class="text-muted">Dibuat <?= tanggal($p['created_at']) ?></small>
        </div>
        <?= badge_status($p['status']) ?>
    </div>

    <div class="card border-0 shadow-sm mb-4"><div class="card-body py-4"><?= view('pesanan/_stepper', ['status' => $p['status']]) ?></div></div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <ul class="list-group list-group-flush">
                    <?php foreach ($items as $i): ?>
                        <li class="list-group-item d-flex gap-3 align-items-center">
                            <img src="<?= foto_produk($i['foto']) ?>" width="64" height="48" class="rounded object-fit-cover" alt="">
                            <div class="flex-grow-1"><?= esc($i['nama_produk']) ?><div class="small text-muted"><?= rupiah($i['harga']) ?> × <?= $i['qty'] ?></div></div>
                            <div class="fw-semibold"><?= rupiah($i['subtotal']) ?></div>
                        </li>
                    <?php endforeach ?>
                    <li class="list-group-item d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($p['subtotal']) ?></span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Ongkos kirim</span><span><?= $p['ongkir'] ? rupiah($p['ongkir']) : 'Gratis' ?></span></li>
                    <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total</span><span><?= rupiah($p['total']) ?></span></li>
                </ul>
            </div>
            <div class="card border-0 shadow-sm"><div class="card-body small">
                <div class="fw-bold mb-1">Dikirim ke</div>
                <?= esc($p['nama_penerima']) ?> · <?= esc($p['telepon']) ?><br><?= nl2br(esc($p['alamat'])) ?>
                <?php if ($p['catatan']): ?><div class="mt-2 text-muted">Catatan: <?= esc($p['catatan']) ?></div><?php endif ?>
                <?php if ($p['resi']): ?><div class="mt-2">Nomor resi: <strong><?= esc($p['resi']) ?></strong></div><?php endif ?>
            </div></div>
        </div>

        <div class="col-lg-5">
            <?php if ($p['status'] === 'baru'): ?>
                <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                    <h2 class="h6 fw-bold">Petunjuk pembayaran</h2>
                    <p class="small mb-2">Transfer tepat <strong class="fs-5"><?= rupiah($p['total']) ?></strong> ke:</p>
                    <?php foreach (toko('rekening') as $r): ?>
                        <div class="border rounded p-2 mb-2 small"><?= esc($r['bank']) ?> · <strong><?= esc($r['nomor']) ?></strong><br>a.n. <?= esc($r['atas_nama']) ?></div>
                    <?php endforeach ?>
                    <p class="small text-muted">Cantumkan kode <?= esc($p['kode']) ?> pada berita transfer.</p>

                    <form method="post" enctype="multipart/form-data" action="<?= site_url('pesanan/' . $p['kode'] . '/bukti') ?>">
                        <?= csrf_field() ?>
                        <label class="form-label small fw-semibold" for="bukti">Unggah bukti transfer (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" id="bukti" name="bukti" accept=".jpg,.jpeg,.png" class="form-control form-control-sm<?= invalid('bukti') ?>">
                        <?= err('bukti') ?>
                        <button class="btn btn-toko btn-sm mt-2"><i class="fas fa-upload me-1"></i> Kirim bukti</button>
                    </form>
                    <?php if ($p['bukti_bayar']): ?>
                        <div class="alert alert-info small mt-3 mb-0">Bukti sudah dikirim dan sedang diperiksa admin. Anda masih bisa menggantinya.</div>
                        <img src="<?= base_url('uploads/bukti/' . $p['bukti_bayar']) ?>" class="img-fluid rounded mt-2 border" alt="Bukti transfer">
                    <?php endif ?>
                </div></div>
                <form method="post" action="<?= site_url('pesanan/' . $p['kode'] . '/batal') ?>" data-confirm="Batalkan pesanan <?= esc($p['kode'], 'attr') ?>?">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm w-100">Batalkan pesanan</button>
                </form>
            <?php elseif ($p['bukti_bayar']): ?>
                <div class="card border-0 shadow-sm"><div class="card-body">
                    <h2 class="h6 fw-bold">Bukti pembayaran</h2>
                    <img src="<?= base_url('uploads/bukti/' . $p['bukti_bayar']) ?>" class="img-fluid rounded border" alt="Bukti transfer">
                </div></div>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
