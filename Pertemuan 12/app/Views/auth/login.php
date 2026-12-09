<?= $this->extend('layouts/auth') ?>

<?= $this->section('ikon') ?>bi-box-arrow-in-right<?= $this->endSection() ?>
<?= $this->section('judul') ?>Masuk ke ShopEase<?= $this->endSection() ?>
<?= $this->section('subjudul') ?>Gunakan email dan password akunmu.<?= $this->endSection() ?>

<?= $this->section('form') ?>
<form action="<?= base_url('login') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control<?= invalid('email') ?>"
               value="<?= lama('email') ?>" placeholder="nama@email.com" autocomplete="email" autofocus>
        <?= err('email') ?>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <input type="password" id="password" name="password" class="form-control<?= invalid('password') ?>"
                   placeholder="Password" autocomplete="current-password">
            <button class="btn btn-lihat" type="button" data-lihat="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
        </div>
        <?= err('password') ?>
    </div>

    <button type="submit" class="btn btn-terra btn-lg w-100">Masuk</button>
</form>
<?= $this->endSection() ?>

<?= $this->section('bawah') ?>
Belum punya akun? <a href="<?= base_url('register') ?>" class="link-terra fw-semibold">Daftar di sini</a>
<?= $this->endSection() ?>
