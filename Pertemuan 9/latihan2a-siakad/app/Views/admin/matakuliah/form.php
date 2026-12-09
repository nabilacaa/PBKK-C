<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f, $d = '') => old($f, $mk[$f] ?? $d); ?>
<div class="card shadow mb-4" style="max-width: 620px"><div class="card-body">
    <form method="post" action="<?= $mk ? site_url("admin/matakuliah/{$mk['id']}") : site_url('admin/matakuliah') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="kode">Kode</label>
                <input id="kode" name="kode" maxlength="10" class="form-control<?= invalid('kode') ?>" value="<?= esc($v('kode')) ?>">
                <?= err('kode') ?>
            </div>
            <div class="form-group col-md-8">
                <label for="nama">Nama mata kuliah</label>
                <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc($v('nama')) ?>">
                <?= err('nama') ?>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="sks">SKS</label>
                <input id="sks" name="sks" type="number" min="1" max="6" class="form-control<?= invalid('sks') ?>" value="<?= esc($v('sks', 3)) ?>">
                <?= err('sks') ?>
            </div>
            <div class="form-group col-md-6">
                <label for="semester">Semester</label>
                <input id="semester" name="semester" type="number" min="1" max="8" class="form-control<?= invalid('semester') ?>" value="<?= esc($v('semester', 1)) ?>">
                <?= err('semester') ?>
            </div>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="<?= site_url('admin/matakuliah') ?>" class="btn btn-light">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
