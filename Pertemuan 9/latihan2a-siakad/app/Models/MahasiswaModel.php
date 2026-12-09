<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nrp', 'nama', 'prodi', 'angkatan', 'dosen_wali_id'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nrp'           => ['label' => 'NRP', 'rules' => 'required|exact_length[10]|is_natural'],
        'nama'          => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
        'prodi'         => ['label' => 'Program studi', 'rules' => 'required|in_list[Teknik Informatika,Sistem Informasi,Teknologi Informasi]'],
        'angkatan'      => ['label' => 'Angkatan', 'rules' => 'required|is_natural|greater_than_equal_to[2000]|less_than_equal_to[2100]'],
        'dosen_wali_id' => ['label' => 'Dosen wali', 'rules' => 'permit_empty|is_not_unique[dosen.id]'],
    ];

    public function daftar(?string $q): array
    {
        $this->select('mahasiswa.*, dosen.nama AS wali')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left');

        if ($q) {
            $this->groupStart()->like('mahasiswa.nrp', $q)->orLike('mahasiswa.nama', $q)->groupEnd();
        }

        return $this->orderBy('mahasiswa.nrp')->findAll();
    }

    public function byUser(int $userId): ?array
    {
        return $this->select('mahasiswa.*, dosen.nama AS wali')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->where('mahasiswa.user_id', $userId)->first();
    }
}
