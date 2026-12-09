<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class PesananModel extends Model
{
    protected $table         = 'pesanan';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'user_id', 'nama_penerima', 'telepon', 'alamat', 'metode_bayar', 'catatan',
        'subtotal', 'ongkir', 'total', 'status', 'bukti_bayar', 'resi'];
    protected $useTimestamps = true;

    /** Label status untuk tampilan. */
    public const LABEL = [
        'baru'       => 'Menunggu Pembayaran',
        'dibayar'    => 'Dibayar',
        'dikirim'    => 'Dikirim',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /**
     * Perpindahan status yang diizinkan. Status hanya maju satu langkah,
     * dan pembatalan hanya bisa dilakukan sebelum barang dikirim.
     */
    public const ALUR = [
        'baru'       => ['dibayar', 'dibatalkan'],
        'dibayar'    => ['dikirim', 'dibatalkan'],
        'dikirim'    => ['selesai'],
        'selesai'    => [],
        'dibatalkan' => [],
    ];

    /**
     * Membuat pesanan dari keranjang dalam satu transaksi.
     * Stok dikurangi dengan perintah bersyarat (stok >= qty), sehingga dua pembeli
     * yang berebut barang terakhir tidak membuat stok menjadi negatif.
     * Bila satu langkah gagal, seluruh perubahan dibatalkan.
     */
    public function buatDariKeranjang(int $userId, array $penerima, array $keranjang): int
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $this->insert([
                'kode'          => $this->kodeBaru(),
                'user_id'       => $userId,
                'nama_penerima' => $penerima['nama_penerima'],
                'telepon'       => $penerima['telepon'],
                'alamat'        => $penerima['alamat'],
                'metode_bayar'  => $penerima['metode_bayar'],
                'catatan'       => $penerima['catatan'] ?: null,
                'subtotal'      => $keranjang['subtotal'],
                'ongkir'        => $keranjang['ongkir'],
                'total'         => $keranjang['total'],
                'status'        => 'baru',
            ]);
            $pesananId = (int) $this->getInsertID();

            foreach ($keranjang['items'] as $item) {
                $db->table('produk')
                    ->set('stok', 'stok - ' . (int) $item['qty'], false)
                    ->where('id', $item['id'])
                    ->where('aktif', 1)
                    ->where('stok >=', (int) $item['qty'])
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new RuntimeException("Stok {$item['nama']} tidak mencukupi.");
                }

                // nama dan harga disalin agar riwayat tidak berubah bila produk diedit
                $db->table('pesanan_item')->insert([
                    'pesanan_id'  => $pesananId,
                    'produk_id'   => $item['id'],
                    'nama_produk' => $item['nama'],
                    'harga'       => $item['harga'],
                    'qty'         => $item['qty'],
                    'subtotal'    => $item['subtotal'],
                ]);
            }

            $db->transCommit();

            return $pesananId;
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e instanceof RuntimeException ? $e : new RuntimeException('Pesanan gagal dibuat.', 0, $e);
        }
    }

    /**
     * Mengubah status sesuai ALUR. Perubahan memakai syarat status lama,
     * sehingga dua klik bersamaan tidak memproses pesanan dua kali.
     * Pembatalan mengembalikan stok tepat satu kali.
     */
    public function ubahStatus(int $id, string $baru, array $tambahan = []): void
    {
        $p = $this->find($id) ?? throw new RuntimeException('Pesanan tidak ditemukan.');

        if (! in_array($baru, self::ALUR[$p['status']] ?? [], true)) {
            throw new RuntimeException(sprintf('Status tidak bisa diubah dari "%s" ke "%s".', self::LABEL[$p['status']], self::LABEL[$baru] ?? $baru));
        }
        if ($baru === 'dibayar' && ! $p['bukti_bayar']) {
            throw new RuntimeException('Pembeli belum mengunggah bukti pembayaran.');
        }
        if ($baru === 'dikirim' && trim((string) ($tambahan['resi'] ?? '')) === '') {
            throw new RuntimeException('Nomor resi wajib diisi sebelum pesanan dikirim.');
        }

        $db = $this->db;
        $db->transBegin();

        $db->table($this->table)
            ->set(['status' => $baru, 'updated_at' => date('Y-m-d H:i:s')] + array_intersect_key($tambahan, ['resi' => 1]))
            ->where('id', $id)
            ->where('status', $p['status'])
            ->update();

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            throw new RuntimeException('Status pesanan sudah berubah. Muat ulang halaman.');
        }

        if ($baru === 'dibatalkan') {
            foreach ($db->table('pesanan_item')->where('pesanan_id', $id)->get()->getResultArray() as $item) {
                $db->table('produk')->set('stok', 'stok + ' . (int) $item['qty'], false)->where('id', $item['produk_id'])->update();
            }
        }

        $db->transCommit();
    }

    public function items(int $id): array
    {
        return $this->db->table('pesanan_item pi')
            ->select('pi.*, p.foto, p.slug, p.aktif')
            ->join('produk p', 'p.id = pi.produk_id')
            ->where('pi.pesanan_id', $id)
            ->get()->getResultArray();
    }

    private function kodeBaru(): string
    {
        $prefix = 'INV-' . date('Ymd') . '-';
        $urut   = $this->like('kode', $prefix, 'after')->countAllResults() + 1;

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
