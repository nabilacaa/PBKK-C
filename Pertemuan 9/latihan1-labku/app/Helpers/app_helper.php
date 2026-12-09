<?php

/**
 * Helper kecil yang dipakai di banyak view.
 * Dimuat otomatis lewat app/Config/Autoload.php ($helpers).
 */

if (! function_exists('user')) {
    /** Data pengguna yang sedang login, atau null. */
    function user(?string $kolom = null)
    {
        $u = session()->get('user');

        return $kolom === null ? $u : ($u[$kolom] ?? null);
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return user('role') === 'admin';
    }
}

if (! function_exists('lab')) {
    /** Identitas laboratorium dari app/Config/Lab.php. */
    function lab(string $kolom)
    {
        return config('Lab')->{$kolom};
    }
}

if (! function_exists('badge_kondisi')) {
    function badge_kondisi(string $kondisi): string
    {
        $warna = ['Baik' => 'success', 'Rusak Ringan' => 'warning', 'Rusak Berat' => 'danger'][$kondisi] ?? 'secondary';

        return '<span class="badge bg-' . $warna . ' badge-' . $warna . '">' . esc($kondisi) . '</span>';
    }
}

if (! function_exists('foto_alat')) {
    /** URL foto alat, atau gambar pengganti bila belum ada foto. */
    function foto_alat(?string $foto): string
    {
        return $foto ? base_url('uploads/alat/' . $foto) : base_url('assets/img/no-image.svg');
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
