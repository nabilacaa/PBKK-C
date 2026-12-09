<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
$aktif   = array_filter($kelas, static fn ($k) => $k['periode'] === akademik('periodeAktif'));
$riwayat = array_filter($kelas, static fn ($k) => $k['periode'] !== akademik('periodeAktif'));
?>
<?php foreach (['Periode aktif' => $aktif, 'Periode sebelumnya' => $riwayat] as $judul => $daftar): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-success"><?= $judul ?></h6></div>
        <div class="table-responsive"><table class="table mb-0">
            <thead class="thead-light"><tr><th>Periode</th><th>Jadwal</th><th>Mata kuliah</th><th>Ruang</th><th class="text-center">Dinilai</th><th class="text-right"></th></tr></thead>
            <tbody>
            <?php if ($daftar === []): ?><tr><td colspan="6" class="text-center text-muted">Tidak ada kelas.</td></tr><?php endif ?>
            <?php foreach ($daftar as $k): ?>
                <tr>
                    <td class="small"><?= esc($k['periode']) ?></td>
                    <td class="text-nowrap"><?= esc($k['hari']) ?>, <?= jam($k['jam_mulai']) ?>–<?= jam($k['jam_selesai']) ?></td>
                    <td><?= esc($k['matakuliah']) ?> <span class="badge badge-light"><?= esc($k['nama_kelas']) ?></span></td>
                    <td><?= esc($k['ruang']) ?></td>
                    <td class="text-center"><?= $dinilai[$k['id']] ?? 0 ?>/<?= $k['peserta'] ?></td>
                    <td class="text-right"><a href="<?= site_url("dosen/kelas/{$k['id']}/nilai") ?>" class="btn btn-sm btn-success"><i class="fas fa-pen"></i> Nilai</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table></div>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>
