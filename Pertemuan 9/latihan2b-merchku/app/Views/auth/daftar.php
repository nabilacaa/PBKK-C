<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h1 class="h4 fw-bold mb-4">Daftar sebagai pelanggan</h1>
            <form method="post" action="<?= site_url('daftar') ?>" novalidate>
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nama">Nama</label>
                        <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc(old('nama')) ?>"><?= err('nama') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="telepon">Nomor HP</label>
                        <input id="telepon" name="telepon" class="form-control<?= invalid('telepon') ?>" value="<?= esc(old('telepon')) ?>" placeholder="08xxxxxxxxxx"><?= err('telepon') ?>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control<?= invalid('email') ?>" value="<?= esc(old('email')) ?>"><?= err('email') ?>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="alamat">Alamat pengiriman</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control<?= invalid('alamat') ?>"><?= esc(old('alamat')) ?></textarea><?= err('alamat') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" name="password" type="password" class="form-control<?= invalid('password') ?>"><?= err('password') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="konfirmasi">Ulangi password</label>
                        <input id="konfirmasi" name="konfirmasi" type="password" class="form-control<?= invalid('konfirmasi') ?>"><?= err('konfirmasi') ?>
                    </div>
                </div>
                <button class="btn btn-toko w-100 mt-4">Buat Akun</button>
            </form>
        </div></div>
    </div></div>
</div>
<?= $this->endSection() ?>
