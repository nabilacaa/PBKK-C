<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$ubah = $alat !== null;
// old() mengembalikan isian sebelumnya bila validasi gagal; bila tidak ada, pakai data dari database
$v = static fn (string $f, $default = '') => old($f, $alat[$f] ?? $default);
?>
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data"
              action="<?= $ubah ? site_url('admin/alat/' . $alat['id']) : site_url('admin/alat') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="kode">Kode alat</label>
                            <input id="kode" name="kode" class="form-control<?= invalid('kode') ?>" value="<?= esc($v('kode')) ?>" placeholder="LAB-013" maxlength="7">
                            <?= err('kode') ?>
                        </div>
                        <div class="form-group col-md-8">
                            <label for="nama">Nama alat</label>
                            <input id="nama" name="nama" class="form-control<?= invalid('nama') ?>" value="<?= esc($v('nama')) ?>">
                            <?= err('nama') ?>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="kategori">Kategori</label>
                            <select id="kategori" name="kategori" class="form-control<?= invalid('kategori') ?>">
                                <option value="">Pilih kategori</option>
                                <?php foreach (lab('kategori') as $k): ?>
                                    <option <?= $v('kategori') === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= err('kategori') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="merek">Merek</label>
                            <input id="merek" name="merek" class="form-control<?= invalid('merek') ?>" value="<?= esc($v('merek')) ?>">
                            <?= err('merek') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="jumlah">Jumlah unit</label>
                            <input id="jumlah" name="jumlah" type="number" min="0" class="form-control<?= invalid('jumlah') ?>" value="<?= esc($v('jumlah', 0)) ?>">
                            <?= err('jumlah') ?>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="kondisi">Kondisi</label>
                            <select id="kondisi" name="kondisi" class="form-control<?= invalid('kondisi') ?>">
                                <?php foreach (lab('kondisi') as $k): ?>
                                    <option <?= $v('kondisi', 'Baik') === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= err('kondisi') ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="lokasi">Lokasi penyimpanan</label>
                            <input id="lokasi" name="lokasi" class="form-control<?= invalid('lokasi') ?>" value="<?= esc($v('lokasi')) ?>">
                            <?= err('lokasi') ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control<?= invalid('deskripsi') ?>"><?= esc($v('deskripsi')) ?></textarea>
                        <?= err('deskripsi') ?>
                    </div>
                </div>

                <div class="col-lg-4">
                    <label for="foto">Foto alat</label>
                    <img id="preview" src="<?= foto_alat($alat['foto'] ?? null) ?>" class="img-fluid rounded border mb-2 w-100" alt="Pratinjau foto">
                    <div class="custom-file">
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="custom-file-input<?= invalid('foto') ?>">
                        <label class="custom-file-label" for="foto">Pilih gambar…</label>
                    </div>
                    <?= err('foto') ?>
                    <small class="form-text text-muted">JPG atau PNG, maksimal 2 MB. <?= $ubah ? 'Kosongkan bila foto tidak diganti.' : '' ?></small>
                    <?php if ($ubah && $alat['foto']): ?>
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="hapus_foto" name="hapus_foto" value="1">
                            <label class="custom-control-label" for="hapus_foto">Hapus foto saat ini</label>
                        </div>
                    <?php endif ?>
                </div>
            </div>

            <hr>
            <button class="btn btn-primary"><i class="fas fa-save"></i> <?= $ubah ? 'Simpan Perubahan' : 'Simpan' ?></button>
            <a href="<?= site_url('admin/alat') ?>" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Pratinjau gambar sebelum form dikirim
    document.getElementById('foto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        this.nextElementSibling.textContent = file.name;
        document.getElementById('preview').src = URL.createObjectURL(file);
    });
</script>
<?= $this->endSection() ?>
