<?php

namespace App\Controllers;

use App\Models\AlatModel;
use App\Models\PesanModel;

class Pages extends BaseController
{
    public function index()
    {
        $model = new AlatModel();

        return view('pages/home', [
            'title'     => 'Beranda',
            'terbaru'   => $model->orderBy('created_at', 'DESC')->findAll(6),
            'ringkasan' => $model->ringkasan(),
        ]);
    }

    public function about()
    {
        return view('pages/about', ['title' => 'Tentang Lab']);
    }

    public function contact()
    {
        return view('pages/contact', ['title' => 'Kontak']);
    }

    public function sendContact()
    {
        $model = new PesanModel();
        $data  = $this->request->getPost(['nama', 'email', 'isi']);

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('contact')->with('success', 'Terima kasih, pesan Anda sudah kami terima.');
    }
}
