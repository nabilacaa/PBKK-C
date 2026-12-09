<?php
/**
 * Daftar riwayat perubahan stok. Dipakai dashboard, halaman stok, dan detail produk.
 *
 * @var list<array<string, mixed>> $riwayat
 */
?>
<?php if ($riwayat === []): ?>
    <p class="text-muted small mb-0">Belum ada perubahan stok.</p>
<?php else: ?>
    <ul class="list-unstyled d-grid gap-2 mb-0 small riwayat-stok">
        <?php foreach ($riwayat as $r): ?>
            <li class="d-flex gap-2">
                <span class="perubahan <?= (int) $r['change'] >= 0 ? 'naik' : 'turun' ?>"><?= (int) $r['change'] > 0 ? '+' : '' ?><?= $r['change'] ?></span>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-truncate"><span class="fw-semibold"><?= esc($r['product'] ?? '') ?></span> · <?= esc($r['note'] ?? '') ?></div>
                    <div class="text-muted">
                        Stok jadi <?= $r['stock_after'] ?> · <?= esc($r['user'] ?? 'Sistem') ?> · <?= date('d-m-Y H:i', strtotime($r['created_at'])) ?>
                    </div>
                </div>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
