<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 · Akses ditolak</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/bootstrap.min.css') ?>">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container text-center py-5">
    <div class="display-1 fw-bold text-danger">403</div>
    <h1 class="h3 fw-bold">Akses ditolak</h1>
    <p class="text-muted mb-4">
        Akun <strong><?= esc($user['username'] ?? '') ?></strong> (peran <?= esc($user['role'] ?? '-') ?>)
        tidak memiliki izin untuk membuka halaman ini.
        <?php if (! empty($pesan)): ?><br><?= esc($pesan) ?><?php endif ?>
    </p>
    <a href="javascript:history.back()" class="btn btn-outline-secondary me-2">Kembali</a>
    <a href="<?= site_url('/') ?>" class="btn btn-primary">Ke beranda</a>
</div>
</body>
</html>
