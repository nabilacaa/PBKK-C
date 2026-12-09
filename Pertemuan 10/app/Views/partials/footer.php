<footer class="footer-toko mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-12 col-md-5">
                <div class="fw-bold fs-4 judul mb-2">Shop<span class="text-mustard">Ease</span></div>
                <p class="mb-0 opacity-75"><?= esc(toko('slogan')) ?></p>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-semibold mb-2">Halaman</div>
                <ul class="list-unstyled mb-0 d-grid gap-1">
                    <li><a href="<?= base_url() ?>">Home</a></li>
                    <li><a href="<?= base_url('produk') ?>">Produk</a></li>
                    <li><a href="<?= base_url('about') ?>">About</a></li>
                    <li><a href="<?= base_url('contact') ?>">Contact</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <div class="fw-semibold mb-2">Kontak</div>
                <ul class="list-unstyled mb-0 d-grid gap-1 opacity-75">
                    <li><i class="bi bi-envelope me-2"></i><?= esc(toko('email')) ?></li>
                    <li><i class="bi bi-telephone me-2"></i><?= esc(toko('telepon')) ?></li>
                    <li><i class="bi bi-clock me-2"></i><?= esc(toko('jam')) ?></li>
                </ul>
            </div>
        </div>
        <hr class="my-4 opacity-25">
        <div class="small opacity-75">&copy; <?= date('Y') ?> ShopEase · Praktikum PBKK Pertemuan 10 · Nabila Shafa Rahayu (5025241150)</div>
    </div>
</footer>
