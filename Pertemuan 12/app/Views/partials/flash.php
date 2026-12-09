<?php
/**
 * Pesan satu kali (flashdata): sukses, info, dan peringatan.
 * Pesan galat per kolom ('galat') ditampilkan terpisah di bawah setiap input oleh helper err().
 */
$jenis = [
    'sukses'     => ['success', 'bi-check-circle-fill'],
    'info'       => ['info', 'bi-info-circle-fill'],
    'peringatan' => ['danger', 'bi-exclamation-triangle-fill'],
];
?>
<?php foreach ($jenis as $kunci => [$warna, $ikon]): ?>
    <?php if (session($kunci)): ?>
        <div class="alert alert-<?= $warna ?> alert-dismissible fade show d-flex gap-2 align-items-start" role="alert">
            <i class="bi <?= $ikon ?> mt-1"></i>
            <div><?= esc(session($kunci)) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>
<?php endforeach ?>
