<?= $this->extend('layouts/app') ?>
<?= $this->section('actions') ?>
<a href="<?= site_url('admin/kelas/tambah') ?>" class="btn btn-success btn-sm shadow-sm"><i class="fas fa-plus fa-sm"></i> Tambah Kelas</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form class="form-inline" method="get">
            <label class="mr-2 small" for="periode">Periode</label>
            <select id="periode" name="periode" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <?php foreach ($daftarPeriode as $p): ?>
                    <option <?= $p === $periode ? 'selected' : '' ?>><?= esc($p) ?></option>
                <?php endforeach ?>
            </select>
        </form>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="thead-light"><tr><th>Hari</th><th>Jam</th><th>Mata kuliah</th><th>Kelas</th><th>Dosen</th><th>Ruang</th><th class="text-center">Peserta</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($kelas as $k): ?>
            <tr>
                <td><?= esc($k['hari']) ?></td>
                <td class="text-nowrap"><?= jam($k['jam_mulai']) ?>–<?= jam($k['jam_selesai']) ?></td>
                <td><?= esc($k['matakuliah']) ?> <span class="small text-muted">(<?= $k['sks'] ?> SKS)</span></td>
                <td><?= esc($k['nama_kelas']) ?></td>
                <td class="small"><?= esc($k['dosen']) ?></td>
                <td><?= esc($k['ruang']) ?></td>
                <td class="text-center"><?= $k['peserta'] ?>/<?= $k['kuota'] ?></td>
                <td class="text-right text-nowrap">
                    <a href="<?= site_url("admin/kelas/{$k['id']}/ubah") ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                    <form method="post" action="<?= site_url("admin/kelas/{$k['id']}/hapus") ?>" class="d-inline" data-confirm="Hapus kelas <?= esc($k['matakuliah'] . ' ' . $k['nama_kelas'], 'attr') ?>?">
                        <?= csrf_field() ?><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
</div>
<?= $this->endSection() ?>
