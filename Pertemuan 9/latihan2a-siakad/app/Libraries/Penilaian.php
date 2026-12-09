<?php

namespace App\Libraries;

/**
 * Perhitungan nilai: nilai akhir, konversi ke huruf, dan indeks prestasi.
 * Semua angka diambil dari app/Config/Akademik.php.
 */
class Penilaian
{
    /** Nilai akhir = 30% tugas + 30% UTS + 40% UAS, dibulatkan dua desimal. */
    public static function nilaiAkhir(float $tugas, float $uts, float $uas): float
    {
        $b = config('Akademik')->bobotKomponen;

        return round($tugas * $b['tugas'] + $uts * $b['uts'] + $uas * $b['uas'], 2);
    }

    /**
     * Mengubah nilai angka menjadi [huruf, bobot].
     * Skala diperiksa dari nilai tertinggi; huruf pertama yang batas bawahnya terpenuhi dipakai.
     */
    public static function konversi(?float $angka): array
    {
        if ($angka === null) {
            return [null, null];
        }

        foreach (config('Akademik')->skala as $batas => [$huruf, $bobot]) {
            if ($angka >= $batas) {
                return [$huruf, $bobot];
            }
        }

        return ['E', 0.0];
    }

    public static function bobot(?string $huruf): ?float
    {
        foreach (config('Akademik')->skala as [$h, $b]) {
            if ($h === $huruf) {
                return $b;
            }
        }

        return null;
    }

    /**
     * Indeks prestasi = jumlah (SKS x bobot) / jumlah SKS,
     * hanya dari mata kuliah yang sudah bernilai.
     *
     * @param list<array{sks:int|string, nilai_huruf:?string}> $baris
     */
    public static function ip(array $baris): array
    {
        $sks = 0;
        $mutu = 0.0;

        foreach ($baris as $r) {
            $b = self::bobot($r['nilai_huruf'] ?? null);
            if ($b === null) {
                continue;
            }
            $sks  += (int) $r['sks'];
            $mutu += (int) $r['sks'] * $b;
        }

        return ['sks' => $sks, 'ip' => $sks > 0 ? round($mutu / $sks, 2) : null];
    }
}
