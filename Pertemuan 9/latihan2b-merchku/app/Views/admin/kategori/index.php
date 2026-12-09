<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4"><div class="table-responsive"><table class="table mb-0">
            <thead class="thead-light"><tr><th>Nama</th><th class="text-center">Produk aktif</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($kategori as $k): ?>
                <tr>
                    <td>
                        <form method="post" action="<?= site_url("admin/kategori/{$k['id']}") ?>" class="form-inline">
                            <?= csrf_field() ?>
                            <input name="nama" value="<?= esc($k['nama']) ?>" class="form-control form-control-sm mr-2" aria-label="Nama kategori">
                            <button class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                    </td>
                    <td class="text-center"><?= $k['jumlah'] ?></td>
                    <td class="text-right">
                        <form method="post" action="<?= site_url("admin/kategori/{$k['id']}/hapus") ?>" data-confirm="Hapus kategori <?= esc($k['nama'], 'attr') ?>?">
                            <?= csrf_field() ?><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table></div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow mb-4"><div class="card-body">
            <h6 class="font-weight-bold text-primary">Kategori baru</h6>
            <form method="post" action="<?= site_url('admin/kategori') ?>">
                <?= csrf_field() ?>
                <input name="nama" class="form-control mb-2" placeholder="Nama kategori" value="<?= esc(old('nama')) ?>">
                <button class="btn btn-primary btn-block">Tambah</button>
            </form>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
