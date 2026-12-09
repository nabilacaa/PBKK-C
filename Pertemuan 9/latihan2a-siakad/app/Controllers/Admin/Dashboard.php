<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db      = db_connect();
        $periode = akademik('periodeAktif');

        return view('admin/dashboard', [
            'title'     => 'Dashboard',
            'perProdi'  => $db->table('mahasiswa')->select('prodi, COUNT(*) AS jumlah')->groupBy('prodi')->orderBy('jumlah', 'DESC')->get()->getResultArray(),
            'jmlMhs'    => $db->table('mahasiswa')->countAllResults(),
            'jmlDosen'  => $db->table('dosen')->countAllResults(),
            'jmlMk'     => $db->table('matakuliah')->countAllResults(),
            'jmlKelas'  => $db->table('kelas')->where('periode', $periode)->countAllResults(),
            'terpadat'  => $db->query(
                'SELECT k.nama_kelas, k.kuota, mk.nama AS matakuliah, d.nama AS dosen, COUNT(krs.id) AS peserta
                 FROM kelas k
                 JOIN matakuliah mk ON mk.id = k.matakuliah_id
                 JOIN dosen d ON d.id = k.dosen_id
                 LEFT JOIN krs ON krs.kelas_id = k.id
                 WHERE k.periode = ?
                 GROUP BY k.id, k.nama_kelas, k.kuota, mk.nama, d.nama
                 ORDER BY peserta DESC LIMIT 5',
                [$periode]
            )->getResultArray(),
        ]);
    }
}
