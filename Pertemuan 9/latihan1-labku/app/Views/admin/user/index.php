<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<a href="<?= site_url('admin/users/tambah') ?>" class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-user-plus fa-sm"></i> Tambah User</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="thead-light"><tr><th>Nama</th><th>Username</th><th>Peran</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= esc($u['nama']) ?></td>
                            <td><?= esc($u['username']) ?></td>
                            <td><span class="badge badge-<?= $u['role'] === 'admin' ? 'primary' : 'info' ?> text-uppercase"><?= esc($u['role']) ?></span></td>
                            <td class="text-right">
                                <?php if ((int) $u['id'] !== (int) user('id')): ?>
                                    <form method="post" action="<?= site_url('admin/users/' . $u['id'] . '/hapus') ?>" class="d-inline" data-confirm="Hapus akun <?= esc($u['username'], 'attr') ?>?">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                <?php else: ?>
                                    <small class="text-muted">akun Anda</small>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Hak akses</h6></div>
            <table class="table table-sm mb-0 small">
                <thead><tr><th>Fitur</th><th>Admin</th><th>Asisten</th></tr></thead>
                <tr><td>Dashboard dan data alat</td><td>Ya</td><td>Ya</td></tr>
                <tr><td>Tambah dan ubah alat</td><td>Ya</td><td>Ya</td></tr>
                <tr><td>Hapus alat</td><td>Ya</td><td>Tidak</td></tr>
                <tr><td>Kelola user</td><td>Ya</td><td>Tidak</td></tr>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
