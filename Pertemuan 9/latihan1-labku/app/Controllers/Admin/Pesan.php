<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesanModel;

class Pesan extends BaseController
{
    public function index()
    {
        $model = new PesanModel();

        return view('admin/pesan/index', [
            'title' => 'Pesan Masuk',
            'pesan' => $model->orderBy('created_at', 'DESC')->paginate(10),
            'pager' => $model->pager,
        ]);
    }
}
