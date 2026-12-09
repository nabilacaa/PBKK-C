<?php

namespace App\Models;

use CodeIgniter\Model;

class PesanModel extends Model
{
    protected $table         = 'pesan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'email', 'isi'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $validationRules = [
        'nama'  => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
        'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
        'isi'   => ['label' => 'Pesan', 'rules' => 'required|min_length[10]|max_length[1000]'],
    ];
}
