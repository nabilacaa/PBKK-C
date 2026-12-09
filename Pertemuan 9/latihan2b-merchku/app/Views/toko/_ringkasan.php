<?php $kurang = toko('gratisOngkir') - $k['subtotal']; ?>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h6 fw-bold">Ringkasan belanja</h2>
        <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($k['subtotal']) ?></span></div>
        <div class="d-flex justify-content-between">
            <span>Ongkos kirim</span>
            <span><?= $k['ongkir'] === 0 ? '<span class="text-success fw-semibold">Gratis</span>' : rupiah($k['ongkir']) ?></span>
        </div>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span><?= rupiah($k['total']) ?></span></div>
        <?php if ($kurang > 0): ?>
            <div class="small text-muted mt-2">Tambah <?= rupiah($kurang) ?> lagi untuk gratis ongkir.</div>
        <?php endif ?>
    </div>
</div>
