<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= esc(toko('slogan')) ?>">
    <title><?= esc($title ?? 'ShopEase') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">

    <?= $this->include('partials/navbar') ?>

    <main class="flex-grow-1">
        <?php if (session('sukses') || session('info') || session('peringatan')): ?>
            <div class="container pt-4"><?= $this->include('partials/flash') ?></div>
        <?php endif ?>
        <?= $this->renderSection('konten') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <?= $this->renderSection('skrip') ?>
</body>
</html>
