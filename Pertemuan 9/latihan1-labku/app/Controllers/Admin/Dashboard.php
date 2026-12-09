<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use App\Models\PesanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $alat = new AlatModel();

        return view('admin/dashboard', [
            'title'     => 'Dashboard',
            'ringkasan' => $alat->ringkasan(),
            'pesan'     => (new PesanModel())->countAllResults(),
            'terbaru'   => $alat->orderBy('updated_at', 'DESC')->findAll(5),
        ]);
    }
}
