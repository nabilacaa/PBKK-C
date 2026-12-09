<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<?= badge_status($p['status']) ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php use App\Models\PesananModel; ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Rincian pesanan</h6></div>
            <div class="table-responsive"><table class="table mb-0">
                <thead class="thead-light"><tr><th>Produk</th><th class="text-right">Harga</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th></tr></thead>
                <?php foreach ($items as $i): ?>
                    <tr>
                        <td><?= esc($i['nama_produk']) ?><?= $i['aktif'] ? '' : ' <span class="badge badge-secondary">disembunyikan</span>' ?></td>
                        <td class="text-right"><?= rupiah($i['harga']) ?></td>
                        <td class="text-center"><?= $i['qty'] ?></td>
                        <td class="text-right"><?= rupiah($i['subtotal']) ?></td>
                    </tr>
                <?php endforeach ?>
                <tr><td colspan="3" class="text-right">Ongkos kirim</td><td class="text-right"><?= $p['ongkir'] ? rupiah($p['ongkir']) : 'Gratis' ?></td></tr>
                <tr class="font-weight-bold"><td colspan="3" class="text-right">Total</td><td class="text-right"><?= rupiah($p['total']) ?></td></tr>
            </table></div>
        </div>
        <div class="card shadow mb-4"><div class="card-body small">
            <div class="row">
                <div class="col-md-6">
                    <div class="font-weight-bold mb-1">Pelanggan</div>
                    <?= esc($p['pelanggan']) ?> · <?= esc($p['email']) ?><br>
                    Dibuat <?= tanggal($p['created_at']) ?> · <?= esc(toko('metodeBayar')[$p['metode_bayar']] ?? $p['metode_bayar']) ?>
                </div>
                <div class="col-md-6">
                    <div class="font-weight-bold mb-1">Dikirim ke</div>
                    <?= esc($p['nama_penerima']) ?> · <?= esc($p['telepon']) ?><br><?= nl2br(esc($p['alamat'])) ?>
                    <?php if ($p['catatan']): ?><br><em>Catatan: <?= esc($p['catatan']) ?></em><?php endif ?>
                    <?php if ($p['resi']): ?><br>Resi: <strong><?= esc($p['resi']) ?></strong><?php endif ?>
                </div>
            </div>
        </div></div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Bukti pembayaran</h6></div>
            <div class="card-body">
                <?php if ($p['bukti_bayar']): ?>
                    <a href="<?= base_url('uploads/bukti/' . $p['bukti_bayar']) ?>" target="_blank"><img src="<?= base_url('uploads/bukti/' . $p['bukti_bayar']) ?>" class="img-fluid rounded border" alt="Bukti"></a>
                <?php else: ?>
                    <p class="text-muted small mb-0">Pembeli belum mengunggah bukti pembayaran.</p>
                <?php endif ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Tindakan</h6></div>
            <div class="card-body">
                <?php if ($boleh === []): ?>
                    <p class="text-muted small mb-0">Pesanan sudah <?= strtolower(PesananModel::LABEL[$p['status']]) ?>. Tidak ada tindakan lanjutan.</p>
                <?php endif ?>
                <?php foreach ($boleh as $s): ?>
                    <form method="post" action="<?= site_url("admin/pesanan/{$p['id']}/status") ?>" class="mb-2"
                          <?= $s === 'dibatalkan' ? 'data-confirm="Batalkan pesanan ini? Stok produk akan dikembalikan."' : '' ?>>
                        <?= csrf_field() ?>
                        <input type="hidden" name="status" value="<?= $s ?>">
                        <?php if ($s === 'dikirim'): ?>
                            <input name="resi" class="form-control form-control-sm mb-2" placeholder="Nomor resi pengiriman">
                        <?php endif ?>
                        <?php
                        [$teks, $warna] = match ($s) {
                            'dibayar'    => ['Konfirmasi pembayaran', 'success'],
                            'dikirim'    => ['Tandai dikirim', 'primary'],
                            'selesai'    => ['Tandai selesai', 'success'],
                            'dibatalkan' => ['Batalkan pesanan', 'outline-danger'],
                        };
                        $mati = $s === 'dibayar' && ! $p['bukti_bayar'];
                        ?>
                        <button class="btn btn-<?= $warna ?> btn-block btn-sm" <?= $mati ? 'disabled title="Menunggu bukti pembayaran"' : '' ?>><?= $teks ?></button>
                    </form>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
