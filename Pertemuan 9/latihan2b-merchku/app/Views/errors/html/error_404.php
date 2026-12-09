<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · Halaman tidak ditemukan</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/bootstrap.min.css') ?>">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container text-center py-5">
    <div class="display-1 fw-bold text-secondary">404</div>
    <h1 class="h3 fw-bold">Halaman tidak ditemukan</h1>
    <p class="text-muted mb-4">
        <?php if (ENVIRONMENT !== 'production' && isset($message) && $message !== '' && ! str_contains($message, 'Can\'t find a route')) : ?>
            <?= nl2br(esc($message)) ?>
        <?php else : ?>
            Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.
        <?php endif ?>
    </p>
    <a href="<?= site_url('/') ?>" class="btn btn-primary">Ke beranda</a>
</div>
</body>
</html>
