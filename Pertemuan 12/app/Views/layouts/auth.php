<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="halaman-auth d-flex flex-column min-vh-100">

    <header class="container py-3 d-flex justify-content-between align-items-center">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="<?= base_url() ?>">
            <span class="logo-kotak"><i class="bi bi-bag-check-fill"></i></span>
            <span>Shop<span class="text-terra">Ease</span></span>
        </a>
        <a href="<?= base_url() ?>" class="link-terra small fw-semibold"><i class="bi bi-arrow-left me-1"></i>Kembali ke toko</a>
    </header>

    <main class="flex-grow-1 d-flex align-items-center py-4">
        <div class="container">
            <div class="kartu-auth mx-auto">
                <div class="kepala-auth">
                    <span class="ikon-auth"><i class="bi <?= $this->renderSection('ikon') ?>"></i></span>
                    <h1 class="h3 judul fw-bold mb-1"><?= $this->renderSection('judul') ?></h1>
                    <p class="text-muted mb-0"><?= $this->renderSection('subjudul') ?></p>
                </div>
                <div class="isi-auth">
                    <?= $this->include('partials/flash') ?>
                    <?= $this->renderSection('form') ?>
                </div>
            </div>
            <p class="text-center small text-muted mt-3 mb-0"><?= $this->renderSection('bawah') ?></p>
        </div>
    </main>

    <footer class="container py-3 small text-muted text-center">&copy; <?= date('Y') ?> ShopEase · Praktikum PBKK Pertemuan 12</footer>

    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        // Tombol tampilkan/sembunyikan password.
        document.querySelectorAll('[data-lihat]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                const input = document.getElementById(tombol.dataset.lihat);
                const terlihat = input.type === 'text';
                input.type = terlihat ? 'password' : 'text';
                tombol.innerHTML = terlihat ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
                tombol.setAttribute('aria-label', terlihat ? 'Tampilkan password' : 'Sembunyikan password');
            });
        });
    </script>
</body>
</html>
