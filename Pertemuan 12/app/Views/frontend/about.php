<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="kepala-halaman py-5">
    <div class="container">
        <span class="badge-pil mb-3">About</span>
        <h1 class="display-5 judul fw-bold">Tentang ShopEase</h1>
        <p class="lead mb-0 col-lg-8">Toko online kecil dari Surabaya yang menjual barang sehari-hari dengan harga jujur dan layanan yang ramah.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-12 col-lg-7">
                <h2 class="judul fw-bold mb-3">Cerita kami</h2>
                <p>ShopEase berawal dari keinginan sederhana: belanja online seharusnya tidak membingungkan. Banyak toko menampilkan harga murah, tetapi biaya tambahannya baru terlihat saat membayar.</p>
                <p class="mb-0">Karena itu kami memilih produk yang benar-benar kami pakai sendiri, menuliskan harga apa adanya, dan menjawab setiap pertanyaan secara langsung.</p>
            </div>
            <div class="col-12 col-lg-5">
                <div class="kartu-janji">
                    <i class="bi bi-quote fs-1 text-terra"></i>
                    <p class="fs-5 judul mb-3">Kami hanya menjual barang yang berani kami rekomendasikan ke teman sendiri.</p>
                    <div class="small text-muted">Janji tim ShopEase</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="judul fw-bold mb-4">Yang kami pegang</h2>
        <div class="row g-3 g-lg-4">
            <?php foreach ($nilai as [$ikon, $judul, $isi]): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="kartu-fitur h-100">
                        <i class="bi <?= $ikon ?>"></i>
                        <h3 class="h6 fw-bold mt-3"><?= esc($judul) ?></h3>
                        <p class="small text-muted mb-0"><?= esc($isi) ?></p>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="judul fw-bold mb-4">Cara belanja</h2>
        <ol class="langkah row g-3 list-unstyled mb-0">
            <?php foreach ($langkah as $i => [$judul, $isi]): ?>
                <li class="col-12 col-md-4">
                    <div class="kartu-langkah h-100">
                        <span class="nomor"><?= $i + 1 ?></span>
                        <div>
                            <div class="fw-bold"><?= esc($judul) ?></div>
                            <div class="small text-muted"><?= esc($isi) ?></div>
                        </div>
                    </div>
                </li>
            <?php endforeach ?>
        </ol>
    </div>
</section>

<?= $this->endSection() ?>
