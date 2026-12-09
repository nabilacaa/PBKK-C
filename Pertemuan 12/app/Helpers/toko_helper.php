<?php

/**
 * Helper ShopEase: fungsi kecil yang dipakai di banyak view.
 * Dimuat untuk semua controller lewat BaseController::$helpers.
 */

if (! function_exists('toko')) {
    /**
     * Mengambil satu nilai dari app/Config/Toko.php.
     */
    function toko(string $kunci): mixed
    {
        return config('Toko')->{$kunci} ?? null;
    }
}

if (! function_exists('rupiah')) {
    /**
     * 299000 => "Rp299.000"
     */
    function rupiah(int|float $angka): string
    {
        return 'Rp' . number_format($angka, 0, ',', '.');
    }
}

if (! function_exists('menu_aktif')) {
    /**
     * Mengembalikan " active" bila menu sama dengan halaman yang dibuka.
     */
    function menu_aktif(string $menu, ?string $halaman): string
    {
        return $menu === $halaman ? ' active' : '';
    }
}

if (! function_exists('err')) {
    /**
     * Pesan galat validasi untuk satu kolom (dari flashdata 'galat').
     */
    function err(string $kolom): string
    {
        $galat = session('galat') ?? [];

        return isset($galat[$kolom])
            ? '<div class="invalid-feedback d-block">' . esc($galat[$kolom]) . '</div>'
            : '';
    }
}

if (! function_exists('invalid')) {
    /**
     * Kelas Bootstrap " is-invalid" bila kolom gagal validasi.
     */
    function invalid(string $kolom): string
    {
        return isset((session('galat') ?? [])[$kolom]) ? ' is-invalid' : '';
    }
}

if (! function_exists('lama')) {
    /**
     * Isian lama dari flashdata 'lama' (dipakai form login, register, dan profil).
     * Berbeda dengan withInput(), password tidak pernah ikut disimpan.
     */
    function lama(string $kolom, string $bawaan = ''): string
    {
        return esc((session('lama') ?? [])[$kolom] ?? $bawaan);
    }
}
