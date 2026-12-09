<?php

if (! function_exists('user')) {
    function user(?string $kolom = null)
    {
        $u = session()->get('user');

        return $kolom === null ? $u : ($u[$kolom] ?? null);
    }
}

if (! function_exists('akademik')) {
    /** Nilai dari app/Config/Akademik.php. */
    function akademik(string $kolom)
    {
        return config('Akademik')->{$kolom};
    }
}

if (! function_exists('jam')) {
    /** "07:00:00" -> "07.00" */
    function jam(?string $t): string
    {
        return $t ? str_replace(':', '.', substr($t, 0, 5)) : '-';
    }
}

if (! function_exists('angka')) {
    function angka($n, int $desimal = 2): string
    {
        return $n === null || $n === '' ? '-' : number_format((float) $n, $desimal, ',', '.');
    }
}

if (! function_exists('badge_huruf')) {
    function badge_huruf(?string $h): string
    {
        if ($h === null) {
            return '<span class="badge badge-light">Belum</span>';
        }
        $warna = match ($h) {
            'A', 'AB' => 'success',
            'B', 'BC' => 'primary',
            'C'       => 'info',
            'D'       => 'warning',
            default   => 'danger',
        };

        return '<span class="badge badge-' . $warna . '">' . esc($h) . '</span>';
    }
}
