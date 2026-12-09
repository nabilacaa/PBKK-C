<?= $this->extend('layouts/app') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('mahasiswa/transkrip') ?>" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print"></i> Transkrip</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-left-success shadow h-100 py-2"><div class="card-body">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">IPK</div>
            <div class="h3 mb-0 font-weight-bold text-gray-800"><?= angka($ipk['ip']) ?></div>
        </div></div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-left-info shadow h-100 py-2"><div class="card-body">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">SKS bernilai</div>
            <div class="h3 mb-0 font-weight-bold text-gray-800"><?= $ipk['sks'] ?></div>
        </div></div>
    </div>
</div>

<?php foreach ($perPeriode as $periode => $baris): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-success"><?= esc($periode) ?></h6>
            <span class="small">IPS <strong><?= angka($ips[$periode]['ip']) ?></strong> · <?= $ips[$periode]['sks'] ?> SKS bernilai</span>
        </div>
        <div class="table-responsive"><table class="table table-sm mb-0">
            <thead class="thead-light"><tr><th>Kode</th><th>Mata kuliah</th><th class="text-center">SKS</th><th class="text-center">Tugas</th><th class="text-center">UTS</th><th class="text-center">UAS</th><th class="text-center">Akhir</th><th class="text-center">Huruf</th></tr></thead>
            <tbody>
            <?php foreach ($baris as $r): ?>
                <tr>
                    <td><?= esc($r['kode']) ?></td>
                    <td><?= esc($r['matakuliah']) ?></td>
                    <td class="text-center"><?= $r['sks'] ?></td>
                    <td class="text-center"><?= angka($r['nilai_tugas']) ?></td>
                    <td class="text-center"><?= angka($r['nilai_uts']) ?></td>
                    <td class="text-center"><?= angka($r['nilai_uas']) ?></td>
                    <td class="text-center"><?= angka($r['nilai_akhir']) ?></td>
                    <td class="text-center"><?= badge_huruf($r['nilai_huruf']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table></div>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>
