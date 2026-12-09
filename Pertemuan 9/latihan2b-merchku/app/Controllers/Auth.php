<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return user() ? redirect()->to('/') : view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt()
    {
        $user = (new UserModel())->where('email', strtolower(trim((string) $this->request->getPost('email'))))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $this->masuk($user);

        // Kembali ke halaman yang tadi dituju (misalnya checkout), bila ada
        $tujuan = session()->get('redirect_to') ?? site_url($user['role'] === 'admin' ? 'admin' : '/');
        session()->remove('redirect_to');

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function daftar()
    {
        return view('auth/daftar', ['title' => 'Daftar']);
    }

    public function simpanDaftar()
    {
        $data          = $this->request->getPost(['nama', 'email', 'telepon', 'alamat', 'password', 'konfirmasi']);
        $data['email'] = strtolower(trim((string) $data['email']));

        $rules = [
            'nama'       => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'      => ['label' => 'Email', 'rules' => 'required|valid_email|is_unique[users.email]'],
            'telepon'    => ['label' => 'Nomor HP', 'rules' => 'required|regex_match[/^08\d{8,11}$/]'],
            'alamat'     => ['label' => 'Alamat', 'rules' => 'required|min_length[10]'],
            'password'   => ['label' => 'Password', 'rules' => 'required|min_length[8]'],
            'konfirmasi' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        unset($data['konfirmasi']);
        $model = new UserModel();
        $id    = $model->insert($data + ['role' => 'pelanggan']);
        $this->masuk($model->find($id));

        $tujuan = session()->get('redirect_to') ?? site_url('/');
        session()->remove('redirect_to');

        return redirect()->to($tujuan)->with('success', 'Akun berhasil dibuat.');
    }

    public function logout()
    {
        session()->remove('user');   // keranjang tetap disimpan
        session()->regenerate(true);

        return redirect()->to('/')->with('success', 'Anda sudah keluar.');
    }

    private function masuk(array $user): void
    {
        session()->regenerate();
        session()->set('user', [
            'id'    => (int) $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);
    }
}
