<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php use App\Models\PesananModel; ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-sm <?= $status === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
        <?php foreach (PesananModel::LABEL as $s => $label): ?>
            <a href="<?= site_url('admin/pesanan?status=' . $s) ?>" class="btn btn-sm <?= $status === $s ? 'btn-primary' : 'btn-outline-secondary' ?>"><?= $label ?></a>
        <?php endforeach ?>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="thead-light"><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th class="text-right">Total</th><th>Status</th><th>Bukti</th><th></th></tr></thead>
        <tbody>
        <?php if ($pesanan === []): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada pesanan.</td></tr><?php endif ?>
        <?php foreach ($pesanan as $p): ?>
            <tr>
                <td class="font-weight-bold"><?= esc($p['kode']) ?></td>
                <td class="small"><?= tanggal($p['created_at']) ?></td>
                <td><?= esc($p['pelanggan']) ?></td>
                <td class="text-right"><?= rupiah($p['total']) ?></td>
                <td><?= badge_status($p['status']) ?></td>
                <td><?= $p['bukti_bayar'] ? '<i class="fas fa-check-circle text-success" title="Sudah diunggah"></i>' : '<span class="text-muted">-</span>' ?></td>
                <td class="text-right"><a href="<?= site_url('admin/pesanan/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <div class="card-footer bg-white"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
