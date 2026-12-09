<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nidn', 'nama', 'email'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nidn'  => ['label' => 'NIDN', 'rules' => 'required|exact_length[10]|is_natural'],
        'nama'  => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
        'email' => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
    ];

    public function denganJumlahKelas(string $periode): array
    {
        return $this->select('dosen.*, COUNT(kelas.id) AS jumlah_kelas')
            ->join('kelas', "kelas.dosen_id = dosen.id AND kelas.periode = {$this->db->escape($periode)}", 'left')
            ->groupBy('dosen.id')
            ->orderBy('dosen.nama')
            ->findAll();
    }

    public function byUser(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }
}
