<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<a href="<?= site_url('admin/alat/tambah') ?>" class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-plus fa-sm"></i> Tambah Alat</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form class="form-row" method="get" action="<?= site_url('admin/alat') ?>">
            <div class="col-md-6 mb-2 mb-md-0">
                <input type="search" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari kode, nama, atau merek">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <select name="kategori" class="form-control form-control-sm">
                    <option value="">Semua kategori</option>
                    <?php foreach (lab('kategori') as $k): ?>
                        <option <?= $k === $kategori ? 'selected' : '' ?>><?= esc($k) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-sm btn-secondary btn-block"><i class="fas fa-search"></i> Cari</button></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
            <tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th class="text-right">Jumlah</th><th>Kondisi</th><th class="text-right">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if ($alat === []): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
            <?php endif ?>
            <?php foreach ($alat as $a): ?>
                <tr>
                    <td><img src="<?= foto_alat($a['foto']) ?>" class="img-thumb" alt=""></td>
                    <td><?= esc($a['kode']) ?></td>
                    <td><?= esc($a['nama']) ?><div class="small text-muted"><?= esc($a['merek'] ?: '-') ?></div></td>
                    <td><?= esc($a['kategori']) ?></td>
                    <td class="text-right"><?= esc($a['jumlah']) ?></td>
                    <td><?= badge_kondisi($a['kondisi']) ?></td>
                    <td class="text-right text-nowrap">
                        <a href="<?= site_url('admin/alat/' . $a['id'] . '/ubah') ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Ubah</a>
                        <?php if (is_admin()): // asisten tidak melihat tombol Hapus ?>
                            <form method="post" action="<?= site_url('admin/alat/' . $a['id'] . '/hapus') ?>" class="d-inline"
                                  data-confirm="Hapus <?= esc($a['nama'], 'attr') ?> (<?= esc($a['kode'], 'attr') ?>)? Tindakan ini tidak dapat dibatalkan.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <small class="text-muted">Total <?= $pager->getTotal() ?> alat</small>
        <?= $pager->links('default', 'bootstrap') ?>
    </div>
</div>
<?= $this->endSection() ?>
