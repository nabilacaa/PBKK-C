<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

class Krs extends BaseController
{
    public function index()
    {
        $periode = akademik('periodeAktif');
        $mhsId   = (int) user('profil_id');
        $krs     = (new KrsModel())->milik($mhsId, $periode);
        $diambil = array_column($krs, 'kelas_id');

        $tersedia = (new KelasModel())->lengkap()
            ->where('kelas.periode', $periode)
            ->orderBy('mk.semester')->orderBy('mk.kode')->orderBy('kelas.nama_kelas')
            ->findAll();

        return view('mahasiswa/krs', [
            'title'    => 'Kartu Rencana Studi',
            'mhs'      => (new MahasiswaModel())->byUser((int) user('id')),
            'krs'      => $krs,
            'totalSks' => array_sum(array_column($krs, 'sks')),
            'tersedia' => array_values(array_filter($tersedia, static fn ($k) => ! in_array($k['id'], $diambil, false))),
        ]);
    }

    public function ambil()
    {
        $alasan = (new KrsModel())->ambil((int) user('profil_id'), (int) $this->request->getPost('kelas_id'));

        return $alasan === null
            ? redirect()->to('mahasiswa/krs')->with('success', 'Kelas berhasil ditambahkan ke KRS.')
            : redirect()->to('mahasiswa/krs')->with('error', 'Gagal mengambil kelas. ' . $alasan);
    }

    public function batal(int $id)
    {
        $alasan = (new KrsModel())->batal((int) user('profil_id'), $id);

        return $alasan === null
            ? redirect()->to('mahasiswa/krs')->with('success', 'Kelas dibatalkan dari KRS.')
            : redirect()->to('mahasiswa/krs')->with('error', $alasan);
    }

    /** Halaman cetak KRS; disimpan sebagai PDF lewat fitur cetak browser. */
    public function cetak()
    {
        $krs = (new KrsModel())->milik((int) user('profil_id'), akademik('periodeAktif'));

        return view('mahasiswa/cetak_krs', [
            'judul'    => 'Kartu Rencana Studi',
            'periode'  => akademik('periodeAktif'),
            'mhs'      => (new MahasiswaModel())->byUser((int) user('id')),
            'krs'      => $krs,
            'totalSks' => array_sum(array_column($krs, 'sks')),
        ]);
    }
}
