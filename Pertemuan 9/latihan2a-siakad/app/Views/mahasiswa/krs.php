<?= $this->extend('layouts/app') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('mahasiswa/krs/cetak') ?>" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print"></i> Cetak KRS</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $maks = akademik('maksSks'); ?>
<div class="row">
    <div class="col-md-8 mb-3">
        <div class="card shadow h-100"><div class="card-body py-3">
            <div class="h5 mb-0"><?= esc($mhs['nama']) ?></div>
            <small class="text-muted"><?= esc($mhs['nrp']) ?> · <?= esc($mhs['prodi']) ?> · Dosen wali: <?= esc($mhs['wali'] ?? '-') ?></small>
        </div></div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow h-100 border-left-<?= $totalSks > $maks - 3 ? 'warning' : 'success' ?>"><div class="card-body py-3">
            <div class="text-xs font-weight-bold text-uppercase text-muted">Total SKS</div>
            <div class="h4 mb-1"><?= $totalSks ?> <small class="text-muted">/ <?= $maks ?></small></div>
            <div class="progress" style="height: 6px"><div class="progress-bar bg-success" style="width: <?= min(100, round($totalSks / $maks * 100)) ?>%"></div></div>
        </div></div>
    </div>
</div>

<?php if (! akademik('krsDibuka')): ?>
    <div class="alert alert-warning">Masa pengisian KRS sudah ditutup.</div>
<?php endif ?>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-success">KRS saya</h6></div>
    <div class="table-responsive"><table class="table mb-0">
        <thead class="thead-light"><tr><th>Kode</th><th>Mata kuliah</th><th class="text-center">SKS</th><th>Kelas</th><th>Jadwal</th><th>Dosen</th><th></th></tr></thead>
        <tbody>
        <?php if ($krs === []): ?><tr><td colspan="7" class="text-center text-muted">Belum ada kelas yang diambil.</td></tr><?php endif ?>
        <?php foreach ($krs as $r): ?>
            <tr>
                <td><?= esc($r['kode']) ?></td>
                <td><?= esc($r['matakuliah']) ?></td>
                <td class="text-center"><?= $r['sks'] ?></td>
                <td><?= esc($r['nama_kelas']) ?></td>
                <td class="text-nowrap small"><?= esc($r['hari']) ?>, <?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?> · <?= esc($r['ruang']) ?></td>
                <td class="small"><?= esc($r['dosen']) ?></td>
                <td class="text-right">
                    <?php if ($r['nilai_huruf'] === null): ?>
                        <form method="post" action="<?= site_url("mahasiswa/krs/{$r['id']}/batal") ?>" data-confirm="Batalkan <?= esc($r['matakuliah'], 'attr') ?>?">
                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Batal</button>
                        </form>
                    <?php else: ?>
                        <?= badge_huruf($r['nilai_huruf']) ?>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-success">Kelas tersedia</h6></div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="thead-light"><tr><th>Kode</th><th>Mata kuliah</th><th class="text-center">SKS</th><th>Kelas</th><th>Jadwal</th><th>Dosen</th><th class="text-center">Kuota</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($tersedia as $k): $penuh = $k['peserta'] >= $k['kuota']; ?>
            <tr class="<?= $penuh ? 'text-muted' : '' ?>">
                <td><?= esc($k['kode']) ?></td>
                <td><?= esc($k['matakuliah']) ?></td>
                <td class="text-center"><?= $k['sks'] ?></td>
                <td><?= esc($k['nama_kelas']) ?></td>
                <td class="text-nowrap small"><?= esc($k['hari']) ?>, <?= jam($k['jam_mulai']) ?>–<?= jam($k['jam_selesai']) ?> · <?= esc($k['ruang']) ?></td>
                <td class="small"><?= esc($k['dosen']) ?></td>
                <td class="text-center"><?= $k['peserta'] ?>/<?= $k['kuota'] ?></td>
                <td class="text-right">
                    <form method="post" action="<?= site_url('mahasiswa/krs/ambil') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kelas_id" value="<?= $k['id'] ?>">
                        <button class="btn btn-sm btn-success" data-sks="<?= $k['sks'] ?>">Ambil</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <div class="card-footer bg-white small text-muted">
        Aturan: periode aktif, maksimal <?= $maks ?> SKS, kuota belum penuh, jadwal tidak bentrok, mata kuliah yang sama tidak diambil dua kali, dan mata kuliah yang sudah lulus tidak diambil lagi.
        Semua aturan diperiksa ulang di server saat tombol Ambil ditekan.
    </div>
</div>
<?= $this->endSection() ?>
