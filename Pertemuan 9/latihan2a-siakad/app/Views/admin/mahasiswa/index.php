<?= $this->extend('layouts/app') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/mahasiswa/tambah') ?>" class="btn btn-success btn-sm shadow-sm"><i class="fas fa-plus fa-sm"></i> Tambah Mahasiswa</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form class="form-inline" method="get">
            <input type="search" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm mr-2" placeholder="Cari NRP atau nama">
            <button class="btn btn-sm btn-secondary"><i class="fas fa-search"></i> Cari</button>
        </form>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="thead-light"><tr><th>NRP</th><th>Nama</th><th>Program studi</th><th>Angkatan</th><th>Dosen wali</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($mahasiswa as $m): ?>
            <tr>
                <td><?= esc($m['nrp']) ?></td>
                <td><?= esc($m['nama']) ?></td>
                <td><?= esc($m['prodi']) ?></td>
                <td><?= esc($m['angkatan']) ?></td>
                <td class="small"><?= esc($m['wali'] ?? '-') ?></td>
                <td class="text-right text-nowrap">
                    <a href="<?= site_url("admin/mahasiswa/{$m['id']}/ubah") ?>" class="btn btn-sm btn-info" title="Ubah"><i class="fas fa-edit"></i></a>
                    <form method="post" action="<?= site_url("admin/mahasiswa/{$m['id']}/reset-password") ?>" class="d-inline" data-confirm="Kembalikan password <?= esc($m['nama'], 'attr') ?> menjadi NRP?">
                        <?= csrf_field() ?><button class="btn btn-sm btn-warning" title="Reset password"><i class="fas fa-key"></i></button>
                    </form>
                    <form method="post" action="<?= site_url("admin/mahasiswa/{$m['id']}/hapus") ?>" class="d-inline" data-confirm="Hapus <?= esc($m['nama'], 'attr') ?>?">
                        <?= csrf_field() ?><button class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
</div>
<?= $this->endSection() ?>
