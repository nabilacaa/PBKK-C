<?php

namespace App\Libraries;

use App\Models\ProdukModel;

/**
 * Keranjang belanja di session.
 * Session hanya menyimpan pasangan [id_produk => jumlah]; harga dan stok
 * selalu dibaca ulang dari database sehingga tidak pernah memakai harga lama.
 */
class Keranjang
{
    private const KEY = 'keranjang';

    public function isi(): array
    {
        return session()->get(self::KEY) ?? [];
    }

    public function jumlahBarang(): int
    {
        return array_sum($this->isi());
    }

    public function tambah(int $produkId, int $qty): void
    {
        $isi             = $this->isi();
        $isi[$produkId]  = ($isi[$produkId] ?? 0) + max(1, $qty);
        session()->set(self::KEY, $isi);
    }

    public function ubah(int $produkId, int $qty): void
    {
        $isi = $this->isi();
        if ($qty <= 0) {
            unset($isi[$produkId]);
        } else {
            $isi[$produkId] = $qty;
        }
        session()->set(self::KEY, $isi);
    }

    public function kosongkan(): void
    {
        session()->remove(self::KEY);
    }

    /**
     * Rincian keranjang dengan harga dan stok terbaru.
     * Jumlah yang melebihi stok disesuaikan otomatis; produk habis atau
     * disembunyikan dikeluarkan dari keranjang. Perubahan dicatat di $catatan.
     */
    public function rincian(): array
    {
        $isi     = $this->isi();
        $items   = [];
        $catatan = [];

        if ($isi !== []) {
            $produk = (new ProdukModel())->whereIn('id', array_keys($isi))->findAll();
            $produk = array_column($produk, null, 'id');

            foreach ($isi as $id => $qty) {
                $p = $produk[$id] ?? null;
                if (! $p || ! $p['aktif'] || $p['stok'] < 1) {
                    $catatan[] = ($p['nama'] ?? 'Produk') . ' dikeluarkan karena sudah tidak tersedia.';
                    unset($isi[$id]);
                    continue;
                }
                if ($qty > $p['stok']) {
                    $catatan[] = "Jumlah {$p['nama']} disesuaikan menjadi {$p['stok']} mengikuti stok.";
                    $qty       = (int) $p['stok'];
                    $isi[$id]  = $qty;
                }
                $items[] = $p + ['qty' => $qty, 'subtotal' => $qty * (int) $p['harga']];
            }
            session()->set(self::KEY, $isi);
        }

        $cfg      = config('Toko');
        $subtotal = array_sum(array_column($items, 'subtotal'));
        $ongkir   = ($subtotal === 0 || $subtotal >= $cfg->gratisOngkir) ? 0 : $cfg->ongkir;

        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'ongkir'   => $ongkir,
            'total'    => $subtotal + $ongkir,
            'catatan'  => $catatan,
        ];
    }
}
