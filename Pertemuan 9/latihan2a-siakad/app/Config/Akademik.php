<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan akademik ditulis di satu file supaya mudah diubah
 * tanpa menyentuh controller.
 */
class Akademik extends BaseConfig
{
    /** Periode yang sedang berjalan dan status masa pengisian KRS. */
    public string $periodeAktif = '2026/2027 Gasal';
    public bool $krsDibuka      = true;

    /** Batas SKS yang boleh diambil dalam satu periode. */
    public int $maksSks = 24;

    /** Komposisi nilai akhir (jumlahnya 1). */
    public array $bobotKomponen = ['tugas' => 0.30, 'uts' => 0.30, 'uas' => 0.40];

    /**
     * Skala nilai: batas bawah nilai angka => [huruf, bobot].
     * Diperiksa dari atas ke bawah; huruf pertama yang batasnya terpenuhi dipakai.
     */
    public array $skala = [
        86 => ['A', 4.0],
        76 => ['AB', 3.5],
        66 => ['B', 3.0],
        61 => ['BC', 2.5],
        56 => ['C', 2.0],
        41 => ['D', 1.0],
        0  => ['E', 0.0],
    ];

    /** Huruf yang dianggap lulus: mata kuliah dengan huruf ini tidak boleh diambil lagi. */
    public array $hurufLulus = ['A', 'AB', 'B', 'BC', 'C'];

    public array $prodi = ['Teknik Informatika', 'Sistem Informasi', 'Teknologi Informasi'];
    public array $hari  = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
}
