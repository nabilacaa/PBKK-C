<?php
/**
 * Form tambah dan ubah kategori. $kategori null berarti mode tambah.
 */
$ubah = $kategori !== null;
$aksi = $ubah ? base_url('admin/categories/' . $kategori['id_category'] . '/update') : base_url('admin/categories');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => $ubah ? 'Ubah Kategori' : 'Tambah Kategori',
    'subjudulPanel' => $ubah ? $kategori['name'] : 'Slug dibuat otomatis dari nama kategori.',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="kartu-form mx-auto" style="max-width: 40rem">
            <form action="<?= $aksi ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama kategori</label>
                    <input type="text" id="name" name="name" class="form-control<?= invalid('name') ?>" maxlength="100"
                           value="<?= lama('name', $kategori['name'] ?? '') ?>">
                    <?= err('name') ?>
                    <?php if ($ubah): ?><div class="form-text">Slug saat ini: <?= esc($kategori['slug']) ?></div><?php endif ?>
                </div>
                <div class="mb-4">
                    <label for="description" class="form-label">Deskripsi <span class="text-muted small">(opsional)</span></label>
                    <textarea id="description" name="description" rows="3" maxlength="500" class="form-control<?= invalid('description') ?>"><?= lama('description', (string) ($kategori['description'] ?? '')) ?></textarea>
                    <?= err('description') ?>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-terra px-4"><?= $ubah ? 'Simpan Perubahan' : 'Simpan Kategori' ?></button>
                    <a href="<?= base_url('admin/categories') ?>" class="btn btn-garis">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
