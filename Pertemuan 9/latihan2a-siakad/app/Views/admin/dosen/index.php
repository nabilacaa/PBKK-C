<?= $this->extend('layouts/app') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/dosen/tambah') ?>" class="btn btn-success btn-sm shadow-sm"><i class="fas fa-plus fa-sm"></i> Tambah Dosen</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead class="thead-light"><tr><th>NIDN</th><th>Nama</th><th>Email</th><th class="text-center">Kelas periode aktif</th><th class="text-right">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($dosen as $d): ?>
        <tr>
            <td><?= esc($d['nidn']) ?></td>
            <td><?= esc($d['nama']) ?></td>
            <td><?= esc($d['email'] ?? '-') ?></td>
            <td class="text-center"><?= $d['jumlah_kelas'] ?></td>
            <td class="text-right text-nowrap">
                <a href="<?= site_url("admin/dosen/{$d['id']}/ubah") ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                <form method="post" action="<?= site_url("admin/dosen/{$d['id']}/hapus") ?>" class="d-inline" data-confirm="Hapus <?= esc($d['nama'], 'attr') ?>?">
                    <?= csrf_field() ?><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
