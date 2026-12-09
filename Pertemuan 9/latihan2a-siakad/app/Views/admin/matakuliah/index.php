<?= $this->extend('layouts/app') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/matakuliah/tambah') ?>" class="btn btn-success btn-sm shadow-sm"><i class="fas fa-plus fa-sm"></i> Tambah Mata Kuliah</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead class="thead-light"><tr><th>Kode</th><th>Nama</th><th class="text-center">SKS</th><th class="text-center">Semester</th><th class="text-right">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($mk as $m): ?>
        <tr>
            <td><?= esc($m['kode']) ?></td>
            <td><?= esc($m['nama']) ?></td>
            <td class="text-center"><?= $m['sks'] ?></td>
            <td class="text-center"><?= $m['semester'] ?></td>
            <td class="text-right text-nowrap">
                <a href="<?= site_url("admin/matakuliah/{$m['id']}/ubah") ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                <form method="post" action="<?= site_url("admin/matakuliah/{$m['id']}/hapus") ?>" class="d-inline" data-confirm="Hapus <?= esc($m['nama'], 'attr') ?>?">
                    <?= csrf_field() ?><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
