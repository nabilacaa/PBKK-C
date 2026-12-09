<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="kepala-halaman py-5">
    <div class="container">
        <span class="badge-pil mb-3">Contact</span>
        <h1 class="display-5 judul fw-bold">Hubungi Kami</h1>
        <p class="lead mb-0 col-lg-8">Tanyakan stok, status pesanan, atau peluang kerja sama. Kami membalas dalam 1×24 jam kerja.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5">

            <!-- Info kontak -->
            <div class="col-12 col-lg-5">
                <div class="kartu-info h-100">
                    <h2 class="h5 judul fw-bold mb-4">Informasi toko</h2>
                    <?php
                    $info = [
                        ['bi-envelope', 'Email', toko('email')],
                        ['bi-telephone', 'Telepon', toko('telepon')],
                        ['bi-whatsapp', 'WhatsApp', toko('wa')],
                        ['bi-geo-alt', 'Alamat', toko('alamat')],
                        ['bi-clock', 'Jam layanan', toko('jam')],
                    ];
                    ?>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <?php foreach ($info as [$ikon, $label, $isi]): ?>
                            <li class="d-flex gap-3">
                                <span class="ikon-bulat"><i class="bi <?= $ikon ?>"></i></span>
                                <div>
                                    <div class="small text-muted"><?= $label ?></div>
                                    <div class="fw-semibold"><?= esc($isi) ?></div>
                                </div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>

            <!-- Formulir -->
            <div class="col-12 col-lg-7">
                <div class="kartu-form">
                    <h2 class="h5 judul fw-bold mb-4">Kirim pesan</h2>

                    <?php if (session('terkirim')): ?>
                        <div class="alert alert-success d-flex gap-2" role="alert">
                            <i class="bi bi-check-circle-fill"></i>
                            <div><?= esc(session('terkirim')) ?></div>
                        </div>
                    <?php endif ?>

                    <?php if (session('galat')): ?>
                        <div class="alert alert-danger d-flex gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>Pesan belum terkirim. Periksa kembali kolom yang ditandai merah.</div>
                        </div>
                    <?php endif ?>

                    <form action="<?= base_url('contact') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control<?= invalid('nama') ?>"
                                       value="<?= old('nama') ?>" placeholder="Nama lengkap">
                                <?= err('nama') ?>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control<?= invalid('email') ?>"
                                       value="<?= old('email') ?>" placeholder="nama@email.com">
                                <?= err('email') ?>
                            </div>
                            <div class="col-12">
                                <label for="topik" class="form-label">Topik</label>
                                <select id="topik" name="topik" class="form-select<?= invalid('topik') ?>">
                                    <option value="">Pilih topik pesan</option>
                                    <?php foreach ($topik as $t): ?>
                                        <option value="<?= esc($t, 'attr') ?>" <?= old('topik') === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <?= err('topik') ?>
                            </div>
                            <div class="col-12">
                                <label for="pesan" class="form-label">Pesan</label>
                                <textarea id="pesan" name="pesan" rows="5" maxlength="1000"
                                          class="form-control<?= invalid('pesan') ?>"
                                          placeholder="Tulis pesanmu minimal 10 karakter"><?= old('pesan') ?></textarea>
                                <div class="d-flex justify-content-between">
                                    <?= err('pesan') ?: '<span></span>' ?>
                                    <small class="text-muted mt-1"><span id="hitung">0</span>/1000</small>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-terra px-4">
                                    <i class="bi bi-send me-1"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    // Penghitung karakter pesan (hanya bantuan tampilan; batas sebenarnya dicek di server).
    const pesan = document.getElementById('pesan');
    const hitung = document.getElementById('hitung');
    const perbarui = () => { hitung.textContent = pesan.value.length; };
    pesan.addEventListener('input', perbarui);
    perbarui();
</script>
<?= $this->endSection() ?>
