<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php use App\Models\PesananModel; ?>
<div class="row">
    <?php foreach ([
        ['Omzet (sudah dibayar)', rupiah($omzet), 'fa-wallet', 'success'],
        ['Menunggu pembayaran', $perStatus['baru'] ?? 0, 'fa-hourglass-half', 'warning'],
        ['Perlu dikirim', $perStatus['dibayar'] ?? 0, 'fa-box', 'info'],
        ['Pelanggan', $pelanggan, 'fa-users', 'primary'],
    ] as [$label, $nilai, $ikon, $warna]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $warna ?> shadow h-100 py-2"><div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= $label ?></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nilai ?></div>
                    </div>
                    <div class="col-auto"><i class="fas <?= $ikon ?> fa-2x text-gray-300"></i></div>
                </div>
            </div></div>
        </div>
    <?php endforeach ?>
</div>
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Pesanan per status</h6></div>
            <ul class="list-group list-group-flush">
                <?php foreach (PesananModel::LABEL as $s => $label): ?>
                    <a href="<?= site_url('admin/pesanan?status=' . $s) ?>" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <?= badge_status($s) ?><span class="font-weight-bold"><?= $perStatus[$s] ?? 0 ?></span>
                    </a>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-danger">Stok menipis (≤ <?= toko('stokMenipis') ?>)</h6></div>
            <ul class="list-group list-group-flush">
                <?php if ($menipis === []): ?><li class="list-group-item text-muted small">Semua stok aman.</li><?php endif ?>
                <?php foreach ($menipis as $m): ?>
                    <a href="<?= site_url("admin/produk/{$m['id']}/ubah") ?>" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <?= esc($m['nama']) ?><span class="badge badge-<?= $m['stok'] < 1 ? 'danger' : 'warning' ?>"><?= $m['stok'] ?></span>
                    </a>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Produk terlaris</h6></div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Produk</th><th class="text-right">Terjual</th></tr></thead>
                <?php foreach ($terlaris as $t): ?>
                    <tr><td><?= esc($t['nama_produk']) ?><div class="small text-muted"><?= rupiah($t['pendapatan']) ?></div></td><td class="text-right"><?= $t['terjual'] ?></td></tr>
                <?php endforeach ?>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
