<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-sm-9 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h1 class="h4 fw-bold text-center mb-1">Masuk</h1>
            <p class="text-center text-muted small mb-4">
                <?= session('redirect_to') && str_contains((string) session('redirect_to'), 'checkout') ? 'Masuk dulu untuk melanjutkan checkout.' : 'Masuk ke akun ' . esc(toko('nama')) ?>
            </p>
            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-control" value="<?= esc(old('email')) ?>" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" name="password" type="password" class="form-control" required>
                </div>
                <button class="btn btn-toko w-100">Masuk</button>
            </form>
            <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="<?= site_url('daftar') ?>">Daftar</a></p>
        </div></div>
    </div></div>
</div>
<?= $this->endSection() ?>
