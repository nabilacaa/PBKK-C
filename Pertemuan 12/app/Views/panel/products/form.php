<?php
/**
 * Form tambah dan ubah produk (satu view). $produk null berarti mode tambah.
 */
$ubah   = $produk !== null;
$aksi   = $ubah ? base_url('admin/products/' . $produk['id_product'] . '/update') : base_url('admin/products');
$nilai  = static fn (string $k, $bawaan = '') => lama($k, (string) ($produk[$k] ?? $bawaan));
$gambar ??= [];
$sisa   = \App\Models\ProductImageModel::MAKS_PER_PRODUK - count($gambar);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => $ubah ? 'Ubah Produk' : 'Tambah Produk',
    'subjudulPanel' => $ubah ? $produk['name'] : 'Lengkapi data produk dan unggah minimal satu gambar.',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <form action="<?= $aksi ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    <div class="kartu-form">
                        <h2 class="h5 judul fw-bold mb-4">Data produk</h2>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label">Nama produk</label>
                                <input type="text" id="name" name="name" class="form-control<?= invalid('name') ?>" value="<?= $nilai('name') ?>" maxlength="150">
                                <?= err('name') ?>
                                <?php if ($ubah): ?><div class="form-text">Slug saat ini: /produk/<?= esc($produk['slug']) ?> (ikut berubah bila nama diubah)</div><?php endif ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="id_category" class="form-label">Kategori</label>
                                <select id="id_category" name="id_category" class="form-select<?= invalid('id_category') ?>">
                                    <option value="">Pilih kategori</option>
                                    <?php foreach ($kategori as $id => $nama): ?>
                                        <option value="<?= $id ?>" <?= $nilai('id_category') === (string) $id ? 'selected' : '' ?>><?= esc($nama) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <?= err('id_category') ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select<?= invalid('status') ?>">
                                    <?php foreach (\App\Models\ProductModel::STATUS as $s): ?>
                                        <option value="<?= $s ?>" <?= $nilai('status', 'tersedia') === $s ? 'selected' : '' ?>><?= label_status($s) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <?= err('status') ?>
                                <div class="form-text">Produk tidak tersedia disembunyikan dari etalase.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="price" class="form-label">Harga (Rp)</label>
                                <input type="text" inputmode="numeric" id="price" name="price" class="form-control<?= invalid('price') ?>"
                                       value="<?= $nilai('price') !== '' ? (int) $nilai('price') : '' ?>" placeholder="contoh: 150000">
                                <?= err('price') ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="stock" class="form-label">Stok</label>
                                <input type="number" min="0" id="stock" name="stock" class="form-control<?= invalid('stock') ?>" value="<?= $nilai('stock', '0') ?>">
                                <?= err('stock') ?>
                                <?php if ($ubah): ?><div class="form-text">Perubahan stok di sini ikut tercatat di riwayat stok.</div><?php endif ?>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea id="description" name="description" rows="5" class="form-control<?= invalid('description') ?>"><?= $nilai('description') ?></textarea>
                                <?= err('description') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="kartu-form mb-4">
                        <h2 class="h5 judul fw-bold mb-1"><?= $ubah ? 'Tambah gambar' : 'Gambar produk' ?></h2>
                        <p class="small text-muted mb-3">
                            JPG, PNG, atau WEBP, maksimal 2 MB per gambar, <?= \App\Libraries\GambarProduk::MAKS_SEKALI ?> gambar sekali simpan,
                            <?= \App\Models\ProductImageModel::MAKS_PER_PRODUK ?> gambar per produk.
                            <?= $ubah ? 'Sisa slot: ' . $sisa . '.' : 'Gambar pertama menjadi gambar utama.' ?>
                        </p>
                        <label class="zona-unggah<?= invalid('images') ?>" for="images">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span>Klik untuk memilih gambar</span>
                        </label>
                        <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="visually-hidden" <?= $ubah && $sisa <= 0 ? 'disabled' : '' ?>>
                        <?= err('images') ?>
                        <div id="pratinjau" class="pratinjau mt-3"></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-terra btn-lg flex-grow-1"><?= $ubah ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
                        <a href="<?= base_url($ubah ? 'admin/products/' . $produk['id_product'] : 'admin/products') ?>" class="btn btn-garis btn-lg">Batal</a>
                    </div>
                </div>
            </div>
        </form>

        <?php if ($ubah): ?>
            <!-- Product Image Gallery: form terpisah karena form tidak boleh bersarang -->
            <div class="kartu-form mt-4" id="galeri">
                <h2 class="h5 judul fw-bold mb-3">Galeri gambar (<?= count($gambar) ?>/<?= \App\Models\ProductImageModel::MAKS_PER_PRODUK ?>)</h2>
                <div class="row g-3">
                    <?php foreach ($gambar as $g): ?>
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                            <div class="kartu-galeri<?= $g['is_primary'] ? ' utama' : '' ?>">
                                <img src="<?= gambar_produk($g['image']) ?>" alt="">
                                <?php if ($g['is_primary']): ?><span class="label-utama">Utama</span><?php endif ?>
                                <div class="d-flex gap-1 p-2">
                                    <?php if (! $g['is_primary']): ?>
                                        <form action="<?= base_url('admin/images/' . $g['id_image'] . '/primary') ?>" method="post" class="flex-grow-1">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-garis w-100 px-2 text-nowrap" type="submit">Jadikan utama</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="flex-grow-1"></span>
                                    <?php endif ?>
                                    <form action="<?= base_url('admin/images/' . $g['id_image'] . '/delete') ?>" method="post" class="form-hapus" data-pesan="Hapus gambar ini dari galeri?">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-ikon text-danger" type="submit" aria-label="Hapus gambar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endif ?>
    </div>
</section>

<?= view('panel/_konfirmasi') ?>

<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    // Pratinjau gambar sebelum disimpan (hanya tampilan; pemeriksaan sebenarnya di server).
    const input = document.getElementById('images');
    const wadah = document.getElementById('pratinjau');
    input?.addEventListener('change', () => {
        wadah.innerHTML = '';
        [...input.files].forEach((f, i) => {
            const item = document.createElement('div');
            item.className = 'item-pratinjau';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(f);
            img.alt = '';
            const info = document.createElement('div');
            info.className = 'small';
            info.innerHTML = '<div class="text-truncate fw-semibold"></div><div class="text-muted"></div>';
            info.children[0].textContent = f.name;
            info.children[1].textContent = (f.size / 1024).toFixed(0) + ' KB' + (f.size > 2 * 1024 * 1024 ? ' · lebih dari 2 MB' : '');
            item.append(img, info);
            wadah.append(item);
        });
    });
</script>
<?= $this->endSection() ?>
