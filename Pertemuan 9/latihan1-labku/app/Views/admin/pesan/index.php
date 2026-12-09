<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="thead-light"><tr><th>Waktu</th><th>Pengirim</th><th>Pesan</th></tr></thead>
            <tbody>
            <?php if ($pesan === []): ?>
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada pesan.</td></tr>
            <?php endif ?>
            <?php foreach ($pesan as $p): ?>
                <tr>
                    <td class="small text-nowrap"><?= tanggal($p['created_at']) ?></td>
                    <td><?= esc($p['nama']) ?><div class="small text-muted"><?= esc($p['email']) ?></div></td>
                    <td><?= nl2br(esc($p['isi'])) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
