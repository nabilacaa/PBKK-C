<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-sm-9 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-flask fa-2x text-lab"></i>
                        <h1 class="h4 fw-bold mt-2 mb-0">Masuk ke <?= esc(lab('nama')) ?></h1>
                        <small class="text-muted">Khusus admin dan asisten lab</small>
                    </div>
                    <?= view('partials/flash') ?>
                    <form method="post" action="<?= site_url('login') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label" for="username">Username</label>
                            <input id="username" name="username" class="form-control" value="<?= esc(old('username')) ?>" autofocus required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password">Password</label>
                            <input id="password" name="password" type="password" class="form-control" required>
                        </div>
                        <button class="btn btn-lab w-100">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
