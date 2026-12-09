<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/produk/tambah') ?>" class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-plus fa-sm"></i> Tambah Produk</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form class="form-inline" method="get">
            <input type="search" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm mr-2" placeholder="Cari nama produk">
            <button class="btn btn-sm btn-secondary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="thead-light"><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th class="text-right">Harga</th><th class="text-center">Stok</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($produk as $p): ?>
            <tr class="<?= $p['aktif'] ? '' : 'text-muted' ?>">
                <td><img src="<?= foto_produk($p['foto']) ?>" class="img-thumb" alt=""></td>
                <td><?= esc($p['nama']) ?></td>
                <td><?= esc($p['kategori']) ?></td>
                <td class="text-right"><?= rupiah($p['harga']) ?></td>
                <td class="text-center"><span class="badge badge-<?= $p['stok'] < 1 ? 'danger' : ($p['stok'] <= toko('stokMenipis') ? 'warning' : 'light') ?>"><?= $p['stok'] ?></span></td>
                <td><?= $p['aktif'] ? '<span class="badge badge-success">Tampil</span>' : '<span class="badge badge-secondary">Disembunyikan</span>' ?></td>
                <td class="text-right text-nowrap">
                    <a href="<?= site_url("admin/produk/{$p['id']}/ubah") ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                    <?php if ($p['aktif']): ?>
                        <form method="post" action="<?= site_url("admin/produk/{$p['id']}/hapus") ?>" class="d-inline"
                              data-confirm="Hapus <?= esc($p['nama'], 'attr') ?>? Produk yang pernah dipesan hanya akan disembunyikan.">
                            <?= csrf_field() ?><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <div class="card-footer bg-white"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
