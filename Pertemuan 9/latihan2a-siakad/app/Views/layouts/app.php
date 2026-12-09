<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'SIAKAD') ?> · SIAKAD</title>
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <style>
        .bg-gradient-primary { background-color: #1d6f5f; background-image: linear-gradient(180deg, #1d6f5f 10%, #124a3f 100%); }
        .table td, .table th { vertical-align: middle; }
        .nilai-input { width: 80px; }
        .row-galat { background: #fde8e8; }
    </style>
</head>
<body id="page-top">
<div id="wrapper">
    <?= view('partials/sidebar') ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?= view('partials/topbar') ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? '') ?></h1>
                        <small class="text-muted">Periode aktif: <?= esc(akademik('periodeAktif')) ?></small>
                    </div>
                    <?= $this->renderSection('actions') ?>
                </div>
                <?= view('partials/flash_admin') ?>
                <?= $this->renderSection('content') ?>
            </div>
        </div>
        <footer class="sticky-footer bg-white">
            <div class="container my-auto"><div class="copyright text-center my-auto">
                <span>SIAKAD · Sistem Informasi Akademik &copy; <?= date('Y') ?></span>
            </div></div>
        </footer>
    </div>
</div>

<script src="<?= base_url('assets/sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/js/sb-admin-2.min.js') ?>"></script>
<script>
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
