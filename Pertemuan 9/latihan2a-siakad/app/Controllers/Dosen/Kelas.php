<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Exceptions\AksesDitolakException;
use App\Models\KelasModel;
use App\Models\KrsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kelas extends BaseController
{
    /** Jadwal mengajar: kelas periode aktif dan riwayat kelas sebelumnya. */
    public function index()
    {
        $kelas = (new KelasModel())->lengkap()
            ->where('kelas.dosen_id', user('profil_id'))
            ->orderBy('kelas.periode', 'DESC')
            ->orderBy("FIELD(kelas.hari, 'Senin','Selasa','Rabu','Kamis','Jumat')", '', false)
            ->orderBy('kelas.jam_mulai')
            ->findAll();

        // jumlah peserta yang sudah dinilai per kelas
        $dinilai = array_column(
            db_connect()->table('krs')->select('kelas_id, COUNT(*) AS n')->where('nilai_huruf IS NOT NULL')->groupBy('kelas_id')->get()->getResultArray(),
            'n',
            'kelas_id'
        );

        return view('dosen/kelas', ['title' => 'Jadwal Mengajar', 'kelas' => $kelas, 'dinilai' => $dinilai]);
    }

    public function nilai(int $id)
    {
        $kelas = $this->kelasSaya($id);

        return view('dosen/nilai', [
            'title'   => 'Input Nilai',
            'kelas'   => $kelas,
            'peserta' => (new KrsModel())->peserta($id),
            'skala'   => akademik('skala'),
            'bobot'   => akademik('bobotKomponen'),
        ]);
    }

    public function simpanNilai(int $id)
    {
        $this->kelasSaya($id);
        $galat = (new KrsModel())->simpanNilai($id, (array) $this->request->getPost('nilai'));

        if ($galat !== []) {
            return redirect()->back()->withInput()->with('error', 'Tidak ada nilai yang disimpan. ' . implode(' ', $galat))->with('galat_nilai', $galat);
        }

        return redirect()->to("dosen/kelas/{$id}/nilai")->with('success', 'Nilai berhasil disimpan.');
    }

    /**
     * Dosen hanya boleh membuka kelas yang ia ampu.
     * Pemeriksaan dilakukan di setiap permintaan, jadi mengetik URL kelas dosen lain tetap ditolak.
     */
    private function kelasSaya(int $id): array
    {
        $kelas = (new KelasModel())->lengkap()->where('kelas.id', $id)->first();

        if (! $kelas) {
            throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');
        }
        if ((int) $kelas['dosen_id'] !== (int) user('profil_id')) {
            throw new AksesDitolakException('Kelas ini diampu oleh dosen lain.');
        }

        return $kelas;
    }
}
