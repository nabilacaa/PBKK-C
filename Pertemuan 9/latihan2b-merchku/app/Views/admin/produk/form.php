<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f, $d = '') => old($f, $p[$f] ?? $d); ?>
<div class="card shadow mb-4"><div class="card-body">
    <form method="post" enctype="multipart/form-data" action="<?= $p ? site_url("admin/produk/{$p['id']}") : site_url('admin/produk') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="form-group">
                    <label for="nama">Nama produk</label>
                    <input id="nama" name="nama" class="form-control<?= invalid('nama') . invalid('slug') ?>" value="<?= esc($v('nama')) ?>">
                    <?= err('nama') . err('slug') ?>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" class="form-control<?= invalid('kategori_id') ?>">
                            <option value="">Pilih</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= (string) $v('kategori_id') === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= err('kategori_id') ?>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="harga">Harga (Rp)</label>
                        <input id="harga" name="harga" inputmode="numeric" class="form-control<?= invalid('harga') ?>" value="<?= esc($v('harga')) ?>">
                        <?= err('harga') ?>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="stok">Stok</label>
                        <input id="stok" name="stok" type="number" min="0" class="form-control<?= invalid('stok') ?>" value="<?= esc($v('stok', 0)) ?>">
                        <?= err('stok') ?>
                    </div>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control<?= invalid('deskripsi') ?>"><?= esc($v('deskripsi')) ?></textarea>
                    <?= err('deskripsi') ?>
                </div>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="aktif" name="aktif" value="1" <?= (string) $v('aktif', '1') === '1' ? 'checked' : '' ?>>
                    <label class="custom-control-label" for="aktif">Tampilkan di toko</label>
                </div>
            </div>
            <div class="col-lg-4">
                <label for="foto">Foto produk</label>
                <img id="preview" src="<?= foto_produk($p['foto'] ?? null) ?>" class="img-fluid rounded border mb-2 w-100" alt="Pratinjau">
                <div class="custom-file">
                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="custom-file-input<?= invalid('foto') ?>">
                    <label class="custom-file-label" for="foto">Pilih gambar…</label>
                </div>
                <?= err('foto') ?>
                <small class="form-text text-muted">JPG atau PNG, maksimal 2 MB.</small>
            </div>
        </div>
        <hr>
        <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        <a href="<?= site_url('admin/produk') ?>" class="btn btn-light">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    document.getElementById('foto').addEventListener('change', function () {
        const f = this.files[0]; if (!f) return;
        this.nextElementSibling.textContent = f.name;
        document.getElementById('preview').src = URL.createObjectURL(f);
    });
</script>
<?= $this->endSection() ?>
