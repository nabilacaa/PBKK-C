<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<?= view('partials/panel_nav', [
    'panel'         => $panel,
    'judulPanel'    => 'Kelola Pengguna',
    'subjudulPanel' => 'Akun pengguna dan peran masing-masing.',
]) ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-3 mb-4">
            <?php
            $kartu = [
                ['Semua akun', array_sum($jumlah), 'bi-people', ''],
                ['Customer', $jumlah['customer'], 'bi-person', 'customer'],
                ['Operator', $jumlah['operator'], 'bi-person-gear', 'operator'],
                ['Admin', $jumlah['admin'], 'bi-shield-lock', 'admin'],
            ];
            ?>
            <?php foreach ($kartu as [$label, $angka, $ikon, $filter]): ?>
                <div class="col-6 col-lg-3">
                    <a href="<?= base_url('admin/users' . ($filter ? '?peran=' . $filter : '')) ?>"
                       class="kartu-angka<?= ($peranAktif ?? '') === $filter ? ' aktif' : '' ?>">
                        <i class="bi <?= $ikon ?>"></i>
                        <div class="angka"><?= $angka ?></div>
                        <div class="small"><?= $label ?></div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>

        <div class="kartu-form p-0 overflow-hidden">
            <div class="d-flex justify-content-between align-items-center p-3 p-lg-4 border-bottom">
                <h2 class="h5 judul fw-bold mb-0">Daftar pengguna<?= $peranAktif ? ' · ' . label_peran($peranAktif) : '' ?></h2>
                <span class="small text-muted"><?= count($pengguna) ?> akun</span>
            </div>

            <div class="table-responsive">
                <table class="table tabel-pengguna align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Nomor HP</th>
                            <th>Terdaftar</th>
                            <th style="width: 15rem">Peran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pengguna as $u): ?>
                            <tr>
                                <td data-label="Nama">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-kecil"><?= esc(inisial($u['name'])) ?></span>
                                        <span class="fw-semibold"><?= esc($u['name']) ?></span>
                                    </div>
                                </td>
                                <td data-label="Email"><?= esc($u['email']) ?></td>
                                <td data-label="Nomor HP"><?= esc($u['phone'] ?? '–') ?></td>
                                <td data-label="Terdaftar"><?= date('d-m-Y H:i', strtotime($u['created_at'])) ?></td>
                                <td data-label="Peran">
                                    <?php if ((int) $u['id_user'] === (int) pengguna('id_user')): ?>
                                        <span class="badge-peran peran-admin">Admin (kamu)</span>
                                    <?php else: ?>
                                        <form action="<?= base_url('admin/users/' . $u['id_user'] . '/peran') ?>" method="post" class="d-flex gap-2">
                                            <?= csrf_field() ?>
                                            <select name="role" class="form-select form-select-sm" aria-label="Peran <?= esc($u['name'], 'attr') ?>">
                                                <?php foreach (\App\Models\UserModel::PERAN as $p): ?>
                                                    <option value="<?= $p ?>" <?= $u['role'] === $p ? 'selected' : '' ?>><?= label_peran($p) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-garis">Simpan</button>
                                        </form>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        <?php if ($pengguna === []): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengguna dengan peran ini.</td></tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
