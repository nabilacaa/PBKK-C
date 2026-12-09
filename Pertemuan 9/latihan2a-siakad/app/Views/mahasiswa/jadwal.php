<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row">
    <?php foreach ($perHari as $hari => $daftar): ?>
        <div class="col-lg mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-2 font-weight-bold text-success"><?= $hari ?></div>
                <div class="card-body p-2">
                    <?php if ($daftar === []): ?><div class="small text-muted p-2">Tidak ada kuliah</div><?php endif ?>
                    <?php foreach ($daftar as $r): ?>
                        <div class="border-left-success border rounded p-2 mb-2">
                            <div class="small font-weight-bold text-gray-800"><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></div>
                            <div><?= esc($r['matakuliah']) ?> <span class="badge badge-light"><?= esc($r['nama_kelas']) ?></span></div>
                            <div class="small text-muted"><?= esc($r['ruang']) ?> · <?= esc($r['dosen']) ?></div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
