<?php

/**
 * Helper autentikasi ShopEase.
 * Dimuat untuk semua controller lewat BaseController::$helpers.
 */

if (! function_exists('sudah_login')) {
    function sudah_login(): bool
    {
        return session('isLoggedIn') === true;
    }
}

if (! function_exists('pengguna')) {
    /**
     * Data pengguna yang sedang login, atau satu kolomnya.
     * pengguna() => ['id_user' => 1, 'name' => ..., ...], pengguna('name') => 'Rani'
     */
    function pengguna(?string $kolom = null): mixed
    {
        if (! sudah_login()) {
            return null;
        }

        $data = [
            'id_user' => session('id_user'),
            'name'    => session('name'),
            'email'   => session('email'),
            'role'    => session('role'),
        ];

        return $kolom === null ? $data : ($data[$kolom] ?? null);
    }
}

if (! function_exists('simpan_sesi')) {
    /**
     * Menyimpan identitas pengguna ke session setelah login berhasil.
     * ID session diganti lebih dulu untuk mencegah session fixation.
     */
    function simpan_sesi(array $user): void
    {
        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'id_user'    => (int) $user['id_user'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
        ]);
    }
}

if (! function_exists('halaman_peran')) {
    /**
     * Halaman awal tiap peran setelah login.
     */
    function halaman_peran(?string $peran): string
    {
        return match ($peran) {
            'admin'    => 'admin',
            'operator' => 'operator',
            default    => '/',
        };
    }
}

if (! function_exists('label_peran')) {
    function label_peran(?string $peran): string
    {
        return match ($peran) {
            'admin'    => 'Admin',
            'operator' => 'Operator',
            'customer' => 'Customer',
            default    => 'Tamu',
        };
    }
}

if (! function_exists('inisial')) {
    /**
     * "Rani Customer" => "RC"
     */
    function inisial(string $nama): string
    {
        $kata = preg_split('/\s+/', trim($nama)) ?: [];
        $huruf = array_map(static fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)), array_slice($kata, 0, 2));

        return implode('', $huruf) ?: '?';
    }
}
