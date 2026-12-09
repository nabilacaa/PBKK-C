<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return match (user('role')) {
            'admin'     => redirect()->to('admin'),
            'dosen'     => redirect()->to('dosen'),
            'mahasiswa' => redirect()->to('mahasiswa/krs'),
            default     => redirect()->to('login'),
        };
    }
}
