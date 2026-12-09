<?php

use App\Models\PesananModel;

if (! function_exists('user')) {
    function user(?string $kolom = null)
    {
        $u = session()->get('user');

        return $kolom === null ? $u : ($u[$kolom] ?? null);
    }
}

if (! function_exists('toko')) {
    function toko(string $kolom)
    {
        return config('Toko')->{$kolom};
    }
}

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp' . number_format((int) $n, 0, ',', '.');
    }
}

if (! function_exists('foto_produk')) {
    function foto_produk(?string $foto): string
    {
        return $foto ? base_url('uploads/produk/' . $foto) : base_url('assets/img/no-image.svg');
    }
}

if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $warna = ['baru' => 'warning', 'dibayar' => 'info', 'dikirim' => 'primary', 'selesai' => 'success', 'dibatalkan' => 'secondary'][$status] ?? 'light';

        return '<span class="badge bg-' . $warna . ' badge-' . $warna . ($warna === 'warning' ? ' text-dark' : '') . '">'
            . esc(PesananModel::LABEL[$status] ?? $status) . '</span>';
    }
}

if (! function_exists('tanggal')) {
    function tanggal(?string $waktu): string
    {
        if (! $waktu) {
            return '-';
        }
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($waktu);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H.i', $t);
    }
}
