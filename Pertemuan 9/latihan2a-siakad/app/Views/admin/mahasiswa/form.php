<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f, $d = '') => old($f, $m[$f] ?? $d); ?>
<div class="card shadow mb-4" style="max-width: 720px"><div class="card-body">
    <form method="post" action="<?= $m ? site_url("admin/mahasiswa/{$m['id']}") : site_url('admin/mahasiswa') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="nrp">NRP</label>
                <input id="nrp" name="nrp" maxlength="10" class="form-control<?= invalid('nrp') ?>" value="<?= esc($v('nrp')) ?>">
                <?= err('nrp') ?>
            </div>
            <div class="form-group col-md-8">
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc($v('nama')) ?>">
                <?= err('nama') ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="prodi">Program studi</label>
                <select id="prodi" name="prodi" class="form-control<?= invalid('prodi') ?>">
                    <option value="">Pilih</option>
                    <?php foreach (akademik('prodi') as $p): ?>
                        <option <?= $v('prodi') === $p ? 'selected' : '' ?>><?= esc($p) ?></option>
                    <?php endforeach ?>
                </select>
                <?= err('prodi') ?>
            </div>
            <div class="form-group col-md-6">
                <label for="angkatan">Angkatan</label>
                <input id="angkatan" name="angkatan" type="number" class="form-control<?= invalid('angkatan') ?>" value="<?= esc($v('angkatan', date('Y'))) ?>">
                <?= err('angkatan') ?>
            </div>
        </div>
        <div class="form-group">
            <label for="dosen_wali_id">Dosen wali</label>
            <select id="dosen_wali_id" name="dosen_wali_id" class="form-control<?= invalid('dosen_wali_id') ?>">
                <option value="">Belum ditentukan</option>
                <?php foreach ($dosen as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= (string) $v('dosen_wali_id') === (string) $d['id'] ? 'selected' : '' ?>><?= esc($d['nama']) ?></option>
                <?php endforeach ?>
            </select>
            <?= err('dosen_wali_id') ?>
        </div>
        <?php if (! $m): ?>
            <p class="small text-muted">Akun login dibuat otomatis dengan NRP sebagai username dan password awal.</p>
        <?php endif ?>
        <button class="btn btn-success">Simpan</button>
        <a href="<?= site_url('admin/mahasiswa') ?>" class="btn btn-light">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
