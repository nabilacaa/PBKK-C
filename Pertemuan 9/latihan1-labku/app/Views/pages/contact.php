<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="page-head py-4 mb-4">
    <div class="container">
        <h1 class="h3 fw-bold mb-1">Kontak</h1>
        <p class="text-muted mb-0">Tanyakan peminjaman atau laporkan alat yang rusak.</p>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="mb-3"><i class="fas fa-map-marker-alt text-lab me-2"></i><?= esc(lab('alamat')) ?></p>
                <p class="mb-3"><i class="fas fa-envelope text-lab me-2"></i><?= esc(lab('email')) ?></p>
                <p class="mb-3"><i class="fas fa-phone text-lab me-2"></i><?= esc(lab('telepon')) ?></p>
                <p class="mb-0"><i class="far fa-clock text-lab me-2"></i><?= esc(lab('jamLayanan')) ?></p>
            </div></div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <?= view('partials/flash') ?>
                <form method="post" action="<?= site_url('contact') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nama">Nama</label>
                            <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc(old('nama')) ?>">
                            <?= err('nama') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control<?= invalid('email') ?>" value="<?= esc(old('email')) ?>">
                            <?= err('email') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="isi">Pesan</label>
                            <textarea id="isi" name="isi" rows="5" class="form-control<?= invalid('isi') ?>"><?= esc(old('isi')) ?></textarea>
                            <?= err('isi') ?>
                        </div>
                        <div class="col-12"><button class="btn btn-lab"><i class="fas fa-paper-plane me-1"></i> Kirim pesan</button></div>
                    </div>
                </form>
            </div></div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
