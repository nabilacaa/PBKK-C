<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · SIAKAD</title>
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <style>.bg-login { background: linear-gradient(135deg, #1d6f5f 0%, #124a3f 100%); }</style>
</head>
<body class="bg-login">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-university fa-3x text-success mb-2"></i>
                        <h1 class="h4 text-gray-900 mb-0">SIAKAD</h1>
                        <small class="text-muted">Sistem Informasi Akademik</small>
                    </div>
                    <?= view('partials/flash_admin') ?>
                    <form class="user" method="post" action="<?= site_url('login') ?>">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <input name="username" class="form-control form-control-user" placeholder="NRP / NIDN / username" value="<?= esc(old('username')) ?>" autofocus required>
                        </div>
                        <div class="form-group">
                            <input name="password" type="password" class="form-control form-control-user" placeholder="Password" required>
                        </div>
                        <button class="btn btn-success btn-user btn-block">Masuk</button>
                    </form>
                    <hr>
                    <p class="small text-muted text-center mb-0">Mahasiswa login dengan NRP, dosen dengan NIDN.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
