<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'Admin') ?> · Panel <?= esc(lab('nama')) ?></title>
    <!-- Aset bawaan template SB Admin 2 (disalin ke public/assets/sb-admin-2) -->
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <style>
        .img-thumb { width: 56px; height: 42px; object-fit: cover; border-radius: .25rem; }
        .bg-gradient-primary { background-color: #0f4c81; background-image: linear-gradient(180deg, #0f4c81 10%, #0a365c 100%); }
        .table td, .table th { vertical-align: middle; }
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
                    <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? '') ?></h1>
                    <?= $this->renderSection('actions') ?>
                </div>
                <?= view('partials/flash_admin') ?>
                <?= $this->renderSection('content') ?>
            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>&copy; <?= date('Y') ?> <?= esc(lab('nama')) ?> · <?= esc(lab('lab')) ?></span>
                </div>
            </div>
        </footer>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

<script src="<?= base_url('assets/sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/js/sb-admin-2.min.js') ?>"></script>
<script>
    // Dialog konfirmasi untuk setiap form yang punya atribut data-confirm
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!confirm(f.dataset.confirm)) { e.preventDefault(); }
        });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
