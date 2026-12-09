<?= $this->extend('layouts/main') ?>

<?= $this->section('konten') ?>

<section class="kepala-halaman py-5">
    <div class="container d-flex flex-column flex-sm-row align-items-sm-center gap-3">
        <span class="avatar avatar-besar"><?= esc(inisial($user['name'])) ?></span>
        <div>
            <h1 class="h2 judul fw-bold mb-1"><?= esc($user['name']) ?></h1>
            <div class="text-muted">
                <?= esc($user['email']) ?> ·
                <span class="badge-peran peran-<?= esc($user['role'], 'attr') ?>"><?= label_peran($user['role']) ?></span>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <div class="kartu-form h-100">
                    <h2 class="h5 judul fw-bold mb-4">Data diri</h2>
                    <form action="<?= base_url('profil') ?>" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label">Nama lengkap</label>
                                <input type="text" id="name" name="name" class="form-control<?= invalid('name') ?>"
                                       value="<?= lama('name', $user['name']) ?>">
                                <?= err('name') ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                                <div class="form-text">Email dipakai untuk masuk dan tidak bisa diubah.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="phone" class="form-label">Nomor HP</label>
                                <input type="tel" id="phone" name="phone" class="form-control<?= invalid('phone') ?>"
                                       value="<?= lama('phone', (string) $user['phone']) ?>" placeholder="08xxxxxxxxxx">
                                <?= err('phone') ?>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Alamat</label>
                                <textarea id="address" name="address" rows="3" class="form-control<?= invalid('address') ?>"><?= lama('address', (string) $user['address']) ?></textarea>
                                <?= err('address') ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-terra px-4">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="kartu-form mb-4" id="password">
                    <h2 class="h5 judul fw-bold mb-4">Ganti password</h2>
                    <form action="<?= base_url('profil/password') ?>" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="password_lama" class="form-label">Password lama</label>
                            <input type="password" id="password_lama" name="password_lama" class="form-control<?= invalid('password_lama') ?>" autocomplete="current-password">
                            <?= err('password_lama') ?>
                        </div>
                        <div class="mb-3">
                            <label for="password_baru" class="form-label">Password baru</label>
                            <input type="password" id="password_baru" name="password_baru" class="form-control<?= invalid('password_baru') ?>" autocomplete="new-password" placeholder="Minimal 8 karakter">
                            <?= err('password_baru') ?>
                        </div>
                        <div class="mb-4">
                            <label for="password_confirm" class="form-label">Ulangi password baru</label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control<?= invalid('password_confirm') ?>" autocomplete="new-password">
                            <?= err('password_confirm') ?>
                        </div>
                        <button type="submit" class="btn btn-garis px-4">Ganti Password</button>
                    </form>
                </div>

                <div class="kartu-info">
                    <h2 class="h6 fw-bold mb-3">Akses akun <?= label_peran($user['role']) ?></h2>
                    <?php
                    $akses = [
                        ['Halaman toko dan profil', true],
                        ['Dashboard operator', $user['role'] === 'operator'],
                        ['Dashboard admin', $user['role'] === 'admin'],
                    ];
                    ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                        <?php foreach ($akses as [$label, $boleh]): ?>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi <?= $boleh ? 'bi-check-circle-fill text-sage' : 'bi-x-circle text-muted' ?>"></i>
                                <span class="<?= $boleh ? '' : 'text-muted' ?>"><?= $label ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                    <div class="small text-muted mt-3">Terdaftar sejak <?= date('d-m-Y', strtotime($user['created_at'])) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
