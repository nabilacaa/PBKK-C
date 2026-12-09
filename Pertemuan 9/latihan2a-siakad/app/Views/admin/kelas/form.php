<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
$v = static fn ($f, $d = '') => old($f, $k[$f] ?? $d);
$j = static fn ($f, $d) => substr((string) $v($f, $d), 0, 5);   // input type="time" butuh format HH:MM
?>
<div class="card shadow mb-4" style="max-width: 820px"><div class="card-body">
    <form method="post" action="<?= $k ? site_url("admin/kelas/{$k['id']}") : site_url('admin/kelas') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group col-md-8">
                <label for="matakuliah_id">Mata kuliah</label>
                <select id="matakuliah_id" name="matakuliah_id" class="form-control<?= invalid('matakuliah_id') ?>">
                    <option value="">Pilih</option>
                    <?php foreach ($mk as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= (string) $v('matakuliah_id') === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['kode'] . ' — ' . $m['nama'] . ' (' . $m['sks'] . ' SKS)') ?></option>
                    <?php endforeach ?>
                </select>
                <?= err('matakuliah_id') ?>
            </div>
            <div class="form-group col-md-4">
                <label for="nama_kelas">Nama kelas</label>
                <input id="nama_kelas" name="nama_kelas" maxlength="5" class="form-control<?= invalid('nama_kelas') ?>" value="<?= esc($v('nama_kelas', 'A')) ?>">
                <?= err('nama_kelas') ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-8">
                <label for="dosen_id">Dosen pengampu</label>
                <select id="dosen_id" name="dosen_id" class="form-control<?= invalid('dosen_id') ?>">
                    <option value="">Pilih</option>
                    <?php foreach ($dosen as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= (string) $v('dosen_id') === (string) $d['id'] ? 'selected' : '' ?>><?= esc($d['nama']) ?></option>
                    <?php endforeach ?>
                </select>
                <?= err('dosen_id') ?>
            </div>
            <div class="form-group col-md-4">
                <label for="periode">Periode</label>
                <input id="periode" name="periode" class="form-control<?= invalid('periode') ?>" value="<?= esc($v('periode', akademik('periodeAktif'))) ?>">
                <?= err('periode') ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label for="hari">Hari</label>
                <select id="hari" name="hari" class="form-control<?= invalid('hari') ?>">
                    <?php foreach (akademik('hari') as $h): ?>
                        <option <?= $v('hari') === $h ? 'selected' : '' ?>><?= $h ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="jam_mulai">Jam mulai</label>
                <input id="jam_mulai" name="jam_mulai" type="time" class="form-control<?= invalid('jam_mulai') ?>" value="<?= esc($j('jam_mulai', '07:00')) ?>">
                <?= err('jam_mulai') ?>
            </div>
            <div class="form-group col-md-3">
                <label for="jam_selesai">Jam selesai</label>
                <input id="jam_selesai" name="jam_selesai" type="time" class="form-control<?= invalid('jam_selesai') ?>" value="<?= esc($j('jam_selesai', '09:30')) ?>">
                <?= err('jam_selesai') ?>
            </div>
            <div class="form-group col-md-3">
                <label for="ruang">Ruang</label>
                <input id="ruang" name="ruang" class="form-control<?= invalid('ruang') ?>" value="<?= esc($v('ruang')) ?>">
                <?= err('ruang') ?>
            </div>
        </div>
        <div class="form-group" style="max-width: 200px">
            <label for="kuota">Kuota</label>
            <input id="kuota" name="kuota" type="number" min="1" class="form-control<?= invalid('kuota') ?>" value="<?= esc($v('kuota', 40)) ?>">
            <?= err('kuota') ?>
        </div>
        <p class="small text-muted">Dosen dan ruang tidak boleh dipakai dua kelas pada jam yang beririsan. Kelas yang bersambung (selesai 09.30, mulai 09.30) tidak dianggap bentrok.</p>
        <button class="btn btn-success">Simpan</button>
        <a href="<?= site_url('admin/kelas') ?>" class="btn btn-light">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
