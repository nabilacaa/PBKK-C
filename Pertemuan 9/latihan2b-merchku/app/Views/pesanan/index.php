<?= $this->extend('layouts/toko') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Pesanan Saya</h1>
    <?php if ($pesanan === []): ?>
        <p class="text-muted">Belum ada pesanan.</p>
    <?php else: ?>
        <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Kode</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($pesanan as $p): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($p['kode']) ?></td>
                    <td class="small"><?= tanggal($p['created_at']) ?></td>
                    <td class="text-end"><?= rupiah($p['total']) ?></td>
                    <td><?= badge_status($p['status']) ?></td>
                    <td class="text-end"><a href="<?= site_url('pesanan/' . $p['kode']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table></div></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
