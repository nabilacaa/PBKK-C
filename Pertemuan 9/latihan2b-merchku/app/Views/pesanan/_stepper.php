<?php
$langkah = ['baru' => 'Menunggu Pembayaran', 'dibayar' => 'Dibayar', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'];
$urutan  = array_keys($langkah);
$posisi  = array_search($status, $urutan, true);
$selesai = $status === 'selesai';
?>
<?php if ($status === 'dibatalkan'): ?>
    <div class="alert alert-secondary mb-0"><i class="fas fa-ban me-1"></i> Pesanan dibatalkan. Stok produk sudah dikembalikan.</div>
<?php else: ?>
    <div class="stepper">
        <?php foreach ($urutan as $i => $s):
            $kelas = ($i < $posisi || $selesai) ? 'done' : ($i === $posisi ? 'now' : ''); ?>
            <div class="step <?= $kelas ?>">
                <div class="dot"><?= $kelas === 'done' ? '<i class="fas fa-check"></i>' : $i + 1 ?></div>
                <?= $langkah[$s] ?>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>
