<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
$old   = old('nilai') ?? [];
$galat = session('galat_nilai') ?? [];
$isi   = static fn ($id, $f, $db) => $old[$id][$f] ?? ($db === null ? '' : (string) (float) $db);
?>
<div class="card shadow mb-3"><div class="card-body py-3">
    <div class="d-flex flex-wrap justify-content-between">
        <div>
            <div class="h5 mb-0"><?= esc($kelas['matakuliah']) ?> — Kelas <?= esc($kelas['nama_kelas']) ?></div>
            <small class="text-muted"><?= esc($kelas['periode']) ?> · <?= esc($kelas['hari']) ?> <?= jam($kelas['jam_mulai']) ?>–<?= jam($kelas['jam_selesai']) ?> · <?= esc($kelas['ruang']) ?></small>
        </div>
        <div class="small text-muted text-md-right">
            Nilai akhir = <?= $bobot['tugas'] * 100 ?>% tugas + <?= $bobot['uts'] * 100 ?>% UTS + <?= $bobot['uas'] * 100 ?>% UAS<br>
            <?php foreach ($skala as $batas => [$h]) echo esc($h) . ' ≥ ' . $batas . '&nbsp; '; ?>
        </div>
    </div>
</div></div>

<form method="post" action="<?= site_url("dosen/kelas/{$kelas['id']}/nilai") ?>">
    <?= csrf_field() ?>
    <div class="card shadow mb-4">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="thead-light"><tr><th>NRP</th><th>Nama</th><th>Tugas</th><th>UTS</th><th>UAS</th><th class="text-center">Akhir</th><th class="text-center">Huruf</th></tr></thead>
            <tbody>
            <?php if ($peserta === []): ?><tr><td colspan="7" class="text-center text-muted">Belum ada peserta.</td></tr><?php endif ?>
            <?php foreach ($peserta as $p): $id = $p['id']; ?>
                <tr class="baris-nilai <?= isset($galat[$id]) ? 'row-galat' : '' ?>">
                    <td><?= esc($p['nrp']) ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <?php foreach (['tugas', 'uts', 'uas'] as $f): ?>
                        <td><input name="nilai[<?= $id ?>][<?= $f ?>]" data-k="<?= $f ?>" type="number" step="0.01" min="0" max="100"
                                   class="form-control form-control-sm nilai-input" value="<?= esc($isi($id, $f, $p['nilai_' . $f])) ?>"></td>
                    <?php endforeach ?>
                    <td class="text-center akhir"><?= angka($p['nilai_akhir']) ?></td>
                    <td class="text-center huruf"><?= badge_huruf($p['nilai_huruf']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table></div>
        <div class="card-footer bg-white">
            <button class="btn btn-success"><i class="fas fa-save"></i> Simpan Nilai</button>
            <a href="<?= site_url('dosen') ?>" class="btn btn-light">Kembali</a>
            <small class="text-muted ml-2">Penyimpanan bersifat atomik: bila ada satu baris yang salah, tidak ada nilai yang tersimpan.</small>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Pratinjau nilai akhir dan huruf saat dosen mengetik.
    // Bobot dan skala diambil dari app/Config/Akademik.php supaya sama dengan perhitungan di server.
    const bobot = <?= json_encode($bobot) ?>;
    const skala = <?= json_encode(array_map(static fn ($b, $v) => [$b, $v[0]], array_keys($skala), $skala)) ?>;
    const warna = {A: 'success', AB: 'success', B: 'primary', BC: 'primary', C: 'info', D: 'warning', E: 'danger'};

    document.querySelectorAll('.baris-nilai').forEach(function (tr) {
        const hitung = function () {
            const v = {};
            let lengkap = true;
            tr.querySelectorAll('input').forEach(function (i) {
                if (i.value === '') lengkap = false;
                v[i.dataset.k] = parseFloat(i.value);
            });
            if (!lengkap) return;
            const akhir = Math.round((v.tugas * bobot.tugas + v.uts * bobot.uts + v.uas * bobot.uas) * 100) / 100;
            const huruf = (skala.find(function (s) { return akhir >= s[0]; }) || [0, 'E'])[1];
            tr.querySelector('.akhir').textContent = akhir.toFixed(2).replace('.', ',');
            tr.querySelector('.huruf').innerHTML = '<span class="badge badge-' + warna[huruf] + '">' + huruf + '</span>';
        };
        tr.querySelectorAll('input').forEach(function (i) { i.addEventListener('input', hitung); });
    });
</script>
<?= $this->endSection() ?>
