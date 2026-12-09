<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => 'Stok Produk',
    'subjudulPanel' => 'Tambah atau kurangi stok. Setiap perubahan dicatat beserta pengubah dan alasannya.',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php $angka = ['semua' => (int) $jumlah['total'], 'rendah' => (int) $jumlah['rendah'], 'habis' => (int) $jumlah['habis']]; ?>
            <?php foreach ($daftarTab as $kunci => $label): ?>
                <a href="<?= base_url('admin/inventory?tab=' . $kunci) ?>" class="chip<?= $tab === $kunci ? ' aktif' : '' ?>">
                    <?= $label ?> <span class="ms-1 opacity-75">(<?= $angka[$kunci] ?>)</span>
                </a>
            <?php endforeach ?>
        </div>

        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="kartu-form p-0 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table tabel-panel align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-end">Stok</th>
                                    <th style="min-width: 18rem">Ubah stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produk as $p): ?>
                                    <tr>
                                        <td data-label="Produk">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= gambar_produk($p['image']) ?>" alt="" class="thumb-kecil">
                                                <div class="min-w-0">
                                                    <a href="<?= base_url('admin/products/' . $p['id_product']) ?>" class="fw-semibold link-kopi"><?= esc($p['name']) ?></a>
                                                    <div class="small text-muted"><?= esc($p['category']) ?> · <?= label_status($p['status']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td data-label="Stok" class="text-end"><span class="angka-stok <?= kelas_stok((int) $p['stock']) ?>"><?= $p['stock'] ?></span></td>
                                        <td data-label="Ubah stok">
                                            <form action="<?= base_url('admin/inventory/' . $p['id_product']) ?>" method="post" class="d-flex gap-2 form-stok">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="tab" value="<?= $tab ?>">
                                                <input type="number" name="perubahan" class="form-control form-control-sm" style="width: 6rem" placeholder="+/-" aria-label="Perubahan stok <?= esc($p['name'], 'attr') ?>" required>
                                                <input type="text" name="catatan" class="form-control form-control-sm" maxlength="150" placeholder="Catatan (opsional)" aria-label="Catatan">
                                                <button type="submit" class="btn btn-sm btn-garis">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                                <?php if ($produk === []): ?>
                                    <tr><td colspan="3" class="text-center text-muted py-5">Tidak ada produk di tab ini.</td></tr>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="small text-muted mt-2 mb-0">Isi angka positif untuk barang masuk (misalnya 10) dan negatif untuk barang keluar (misalnya -3). Stok tidak bisa menjadi kurang dari 0.</p>
            </div>
            <div class="col-12 col-xl-4">
                <div class="kartu-form">
                    <h2 class="h6 fw-bold mb-3">Riwayat terbaru</h2>
                    <?= view('panel/inventory/_riwayat', ['riwayat' => $riwayat]) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
