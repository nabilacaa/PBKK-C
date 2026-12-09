<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table         = 'kelas';
    protected $returnType    = 'array';
    protected $allowedFields = ['matakuliah_id', 'dosen_id', 'periode', 'nama_kelas', 'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'kuota'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'matakuliah_id' => ['label' => 'Mata kuliah', 'rules' => 'required|is_not_unique[matakuliah.id]'],
        'dosen_id'      => ['label' => 'Dosen', 'rules' => 'required|is_not_unique[dosen.id]'],
        'periode'       => ['label' => 'Periode', 'rules' => ['required', 'regex_match[/^\d{4}\/\d{4} (Gasal|Genap)$/]']],
        'nama_kelas'    => ['label' => 'Nama kelas', 'rules' => 'required|alpha_numeric|max_length[5]'],
        'hari'          => ['label' => 'Hari', 'rules' => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat]'],
        'jam_mulai'     => ['label' => 'Jam mulai', 'rules' => ['required', 'regex_match[/^([01]\d|2[0-3]):[0-5]\d(:00)?$/]']],
        'jam_selesai'   => ['label' => 'Jam selesai', 'rules' => ['required', 'regex_match[/^([01]\d|2[0-3]):[0-5]\d(:00)?$/]']],
        'ruang'         => ['label' => 'Ruang', 'rules' => 'required|max_length[20]'],
        'kuota'         => ['label' => 'Kuota', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[200]'],
    ];

    // Aturan yang memakai regex ditulis sebagai array karena polanya mengandung tanda "|"

    /** Kelas beserta nama mata kuliah, dosen, dan jumlah peserta. */
    public function lengkap(): self
    {
        return $this->select('kelas.*, mk.kode, mk.nama AS matakuliah, mk.sks, d.nama AS dosen,
                (SELECT COUNT(*) FROM krs WHERE krs.kelas_id = kelas.id) AS peserta')
            ->join('matakuliah mk', 'mk.id = kelas.matakuliah_id')
            ->join('dosen d', 'd.id = kelas.dosen_id');
    }

    /**
     * Mencari kelas lain di periode dan hari yang sama yang jamnya beririsan
     * dengan dosen atau ruang yang sama.
     * Dua rentang beririsan bila mulai_a < selesai_b dan mulai_b < selesai_a,
     * sehingga kelas yang bersambung (selesai 09.30, mulai 09.30) tidak dianggap bentrok.
     */
    public function cariBentrok(array $d, ?int $kecualiId = null): ?string
    {
        $builder = $this->db->table('kelas k')
            ->select('k.*, mk.nama AS matakuliah, d.nama AS dosen')
            ->join('matakuliah mk', 'mk.id = k.matakuliah_id')
            ->join('dosen d', 'd.id = k.dosen_id')
            ->where('k.periode', $d['periode'])
            ->where('k.hari', $d['hari'])
            ->where('k.jam_mulai <', $d['jam_selesai'])
            ->where('k.jam_selesai >', $d['jam_mulai'])
            ->groupStart()
                ->where('k.dosen_id', $d['dosen_id'])
                ->orWhere('k.ruang', $d['ruang'])
            ->groupEnd();

        if ($kecualiId) {
            $builder->where('k.id !=', $kecualiId);
        }

        $k = $builder->get()->getRowArray();
        if (! $k) {
            return null;
        }

        $jam = substr($k['jam_mulai'], 0, 5) . '–' . substr($k['jam_selesai'], 0, 5);

        return (int) $k['dosen_id'] === (int) $d['dosen_id']
            ? "Jadwal bentrok: {$k['dosen']} sudah mengajar {$k['matakuliah']} ({$k['nama_kelas']}) pada {$k['hari']} {$jam}."
            : "Jadwal bentrok: ruang {$k['ruang']} sudah dipakai {$k['matakuliah']} ({$k['nama_kelas']}) pada {$k['hari']} {$jam}.";
    }
}
