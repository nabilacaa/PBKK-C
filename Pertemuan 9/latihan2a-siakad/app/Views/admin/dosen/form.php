<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f) => old($f, $d[$f] ?? ''); ?>
<div class="card shadow mb-4" style="max-width: 620px"><div class="card-body">
    <form method="post" action="<?= $d ? site_url("admin/dosen/{$d['id']}") : site_url('admin/dosen') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="nidn">NIDN</label>
            <input id="nidn" name="nidn" maxlength="10" class="form-control<?= invalid('nidn') ?>" value="<?= esc($v('nidn')) ?>">
            <?= err('nidn') ?>
        </div>
        <div class="form-group">
            <label for="nama">Nama dan gelar</label>
            <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc($v('nama')) ?>">
            <?= err('nama') ?>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" class="form-control<?= invalid('email') ?>" value="<?= esc($v('email')) ?>">
            <?= err('email') ?>
        </div>
        <?php if (! $d): ?><p class="small text-muted">Akun login dibuat otomatis dengan NIDN sebagai username dan password awal.</p><?php endif ?>
        <button class="btn btn-success">Simpan</button>
        <a href="<?= site_url('admin/dosen') ?>" class="btn btn-light">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
