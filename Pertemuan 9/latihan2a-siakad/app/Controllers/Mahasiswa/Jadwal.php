<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;

class Jadwal extends BaseController
{
    /** Jadwal mingguan disusun dari KRS periode aktif, dikelompokkan per hari. */
    public function index()
    {
        $krs = (new KrsModel())->milik((int) user('profil_id'), akademik('periodeAktif'));
        usort($krs, static fn ($a, $b) => $a['jam_mulai'] <=> $b['jam_mulai']);

        $perHari = array_fill_keys(akademik('hari'), []);
        foreach ($krs as $r) {
            $perHari[$r['hari']][] = $r;
        }

        return view('mahasiswa/jadwal', ['title' => 'Jadwal Kuliah', 'perHari' => $perHari]);
    }
}
