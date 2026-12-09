<?= $this->extend('mahasiswa/_cetak_layout') ?>
<?= $this->section('isi') ?>
<table>
    <thead><tr><th>No</th><th>Periode</th><th>Kode</th><th>Mata kuliah</th><th>SKS</th><th>Nilai</th><th>Huruf</th><th>Bobot</th><th>SKS × Bobot</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $i => $r): $b = \App\Libraries\Penilaian::bobot($r['nilai_huruf']); ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td>
            <td><?= esc($r['periode']) ?></td>
            <td><?= esc($r['kode']) ?></td>
            <td><?= esc($r['matakuliah']) ?></td>
            <td class="c"><?= $r['sks'] ?></td>
            <td class="c"><?= angka($r['nilai_akhir']) ?></td>
            <td class="c"><?= esc($r['nilai_huruf']) ?></td>
            <td class="c"><?= angka($b) ?></td>
            <td class="c"><?= angka($b * $r['sks']) ?></td>
        </tr>
    <?php endforeach ?>
    <tr><th colspan="4" style="text-align:right">Jumlah SKS / IPK</th><th><?= $ipk['sks'] ?></th><th colspan="3" style="text-align:right">IPK</th><th><?= angka($ipk['ip']) ?></th></tr>
    </tbody>
</table>
<?= $this->endSection() ?>
