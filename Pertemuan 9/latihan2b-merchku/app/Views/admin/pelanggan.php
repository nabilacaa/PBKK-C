<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4"><div class="table-responsive"><table class="table mb-0">
    <thead class="thead-light"><tr><th>Nama</th><th>Email</th><th>Nomor HP</th><th>Terdaftar</th><th class="text-center">Pesanan</th><th class="text-right">Total belanja</th></tr></thead>
    <tbody>
    <?php foreach ($pelanggan as $u): ?>
        <tr>
            <td><?= esc($u['nama']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['telepon'] ?? '-') ?></td>
            <td class="small"><?= tanggal($u['created_at']) ?></td>
            <td class="text-center"><?= $u['jumlah_pesanan'] ?></td>
            <td class="text-right"><?= rupiah($u['total_belanja']) ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
