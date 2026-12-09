<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row">
    <?php
    $kartu = [
        ['Jenis alat', $ringkasan['jenis'], 'fa-boxes', 'primary'],
        ['Total unit', $ringkasan['unit'], 'fa-cubes', 'success'],
        ['Perlu perbaikan', $ringkasan['rusak'], 'fa-tools', 'warning'],
        ['Pesan masuk', $pesan, 'fa-envelope', 'info'],
    ];
    foreach ($kartu as [$label, $nilai, $ikon, $warna]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $warna ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= $label ?></div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nilai ?></div>
                        </div>
                        <div class="col-auto"><i class="fas <?= $ikon ?> fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Rincian per kategori</h6></div>
            <div class="card-body">
                <?php $maks = max(array_column($ringkasan['per_kategori'], 'unit') ?: [1]); ?>
                <?php foreach ($ringkasan['per_kategori'] as $k): ?>
                    <h4 class="small font-weight-bold"><?= esc($k['kategori']) ?>
                        <span class="float-right"><?= $k['unit'] ?> unit · <?= $k['jenis'] ?> jenis</span></h4>
                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: <?= round($k['unit'] / $maks * 100) ?>%"></div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Terakhir diperbarui</h6></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Kondisi</th><th>Diperbarui</th></tr></thead>
                    <tbody>
                    <?php foreach ($terbaru as $a): ?>
                        <tr>
                            <td><?= esc($a['kode']) ?></td>
                            <td><?= esc($a['nama']) ?></td>
                            <td><?= badge_kondisi($a['kondisi']) ?></td>
                            <td class="small"><?= tanggal($a['updated_at']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
