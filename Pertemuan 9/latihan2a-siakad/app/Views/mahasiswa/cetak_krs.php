<?= $this->extend('mahasiswa/_cetak_layout') ?>
<?= $this->section('isi') ?>
<table>
    <thead><tr><th>No</th><th>Kode</th><th>Mata kuliah</th><th>Kelas</th><th>SKS</th><th>Jadwal</th><th>Ruang</th><th>Dosen</th></tr></thead>
    <tbody>
    <?php foreach ($krs as $i => $r): ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td>
            <td><?= esc($r['kode']) ?></td>
            <td><?= esc($r['matakuliah']) ?></td>
            <td class="c"><?= esc($r['nama_kelas']) ?></td>
            <td class="c"><?= $r['sks'] ?></td>
            <td><?= esc($r['hari']) ?>, <?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td>
            <td><?= esc($r['ruang']) ?></td>
            <td><?= esc($r['dosen']) ?></td>
        </tr>
    <?php endforeach ?>
    <tr><th colspan="4" style="text-align:right">Total SKS</th><th><?= $totalSks ?></th><th colspan="3"></th></tr>
    </tbody>
</table>
<?= $this->endSection() ?>
