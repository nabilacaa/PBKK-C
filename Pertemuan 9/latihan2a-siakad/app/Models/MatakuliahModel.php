<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table         = 'matakuliah';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'nama', 'sks', 'semester'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'kode'     => ['label' => 'Kode', 'rules' => 'required|alpha_numeric|max_length[10]'],
        'nama'     => ['label' => 'Nama mata kuliah', 'rules' => 'required|max_length[100]'],
        'sks'      => ['label' => 'SKS', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[6]'],
        'semester' => ['label' => 'Semester', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[8]'],
    ];
}
