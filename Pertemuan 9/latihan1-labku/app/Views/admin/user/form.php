<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4" style="max-width: 560px">
    <div class="card-body">
        <form method="post" action="<?= site_url('admin/users') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="nama">Nama</label>
                <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc(old('nama')) ?>">
                <?= err('nama') ?>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" name="username" class="form-control<?= invalid('username') ?>" value="<?= esc(old('username')) ?>">
                <?= err('username') ?>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" class="form-control<?= invalid('password') ?>">
                    <?= err('password') ?>
                </div>
                <div class="form-group col-md-6">
                    <label for="konfirmasi">Ulangi password</label>
                    <input id="konfirmasi" name="konfirmasi" type="password" class="form-control<?= invalid('konfirmasi') ?>">
                    <?= err('konfirmasi') ?>
                </div>
            </div>
            <div class="form-group">
                <label for="role">Peran</label>
                <select id="role" name="role" class="form-control<?= invalid('role') ?>">
                    <option value="asisten" <?= old('role') === 'asisten' ? 'selected' : '' ?>>Asisten</option>
                    <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <?= err('role') ?>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/users') ?>" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
