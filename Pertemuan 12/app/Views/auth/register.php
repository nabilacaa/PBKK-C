<?= $this->extend('layouts/auth') ?>

<?= $this->section('ikon') ?>bi-person-plus<?= $this->endSection() ?>
<?= $this->section('judul') ?>Buat Akun Baru<?= $this->endSection() ?>
<?= $this->section('subjudul') ?>Daftar sebagai customer untuk mulai belanja.<?= $this->endSection() ?>

<?= $this->section('form') ?>
<form action="<?= base_url('register') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="row g-3">
        <div class="col-12">
            <label for="name" class="form-label">Nama lengkap</label>
            <input type="text" id="name" name="name" class="form-control<?= invalid('name') ?>"
                   value="<?= lama('name') ?>" placeholder="Nama lengkap" autocomplete="name">
            <?= err('name') ?>
        </div>
        <div class="col-12 col-sm-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control<?= invalid('email') ?>"
                   value="<?= lama('email') ?>" placeholder="nama@email.com" autocomplete="email">
            <?= err('email') ?>
        </div>
        <div class="col-12 col-sm-6">
            <label for="phone" class="form-label">Nomor HP <span class="text-muted small">(opsional)</span></label>
            <input type="tel" id="phone" name="phone" class="form-control<?= invalid('phone') ?>"
                   value="<?= lama('phone') ?>" placeholder="08xxxxxxxxxx" autocomplete="tel">
            <?= err('phone') ?>
        </div>
        <div class="col-12">
            <label for="address" class="form-label">Alamat <span class="text-muted small">(opsional)</span></label>
            <textarea id="address" name="address" rows="2" class="form-control<?= invalid('address') ?>"
                      placeholder="Alamat pengiriman"><?= lama('address') ?></textarea>
            <?= err('address') ?>
        </div>
        <div class="col-12 col-sm-6">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <input type="password" id="password" name="password" class="form-control<?= invalid('password') ?>"
                       placeholder="Minimal 8 karakter" autocomplete="new-password">
                <button class="btn btn-lihat" type="button" data-lihat="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
            <?= err('password') ?>
        </div>
        <div class="col-12 col-sm-6">
            <label for="password_confirm" class="form-label">Ulangi password</label>
            <input type="password" id="password_confirm" name="password_confirm" class="form-control<?= invalid('password_confirm') ?>"
                   placeholder="Ketik ulang password" autocomplete="new-password">
            <?= err('password_confirm') ?>
        </div>
        <div class="col-12 pt-2">
            <button type="submit" class="btn btn-terra btn-lg w-100">Daftar</button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('bawah') ?>
Sudah punya akun? <a href="<?= base_url('login') ?>" class="link-terra fw-semibold">Masuk</a>
<?= $this->endSection() ?>
