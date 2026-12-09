<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Libraries\Penilaian;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

class Khs extends BaseController
{
    /** KHS: nilai dan IPS per periode, ditambah IPK dari seluruh mata kuliah bernilai. */
    public function index()
    {
        $semua = (new KrsModel())->milik((int) user('profil_id'));

        $perPeriode = [];
        foreach ($semua as $r) {
            $perPeriode[$r['periode']][] = $r;
        }
        krsort($perPeriode);   // periode terbaru di atas

        $ips = array_map(static fn ($baris) => Penilaian::ip($baris), $perPeriode);

        return view('mahasiswa/khs', [
            'title'      => 'Kartu Hasil Studi',
            'perPeriode' => $perPeriode,
            'ips'        => $ips,
            'ipk'        => Penilaian::ip($semua),
        ]);
    }

    /** Transkrip sementara: satu baris per mata kuliah yang sudah bernilai. */
    public function transkrip()
    {
        $bernilai = array_values(array_filter(
            (new KrsModel())->milik((int) user('profil_id')),
            static fn ($r) => $r['nilai_huruf'] !== null
        ));

        return view('mahasiswa/transkrip', [
            'judul' => 'Transkrip Nilai Sementara',
            'mhs'  => (new MahasiswaModel())->byUser((int) user('id')),
            'rows' => $bernilai,
            'ipk'  => Penilaian::ip($bernilai),
        ]);
    }
}
