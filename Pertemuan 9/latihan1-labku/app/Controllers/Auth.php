<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (user()) {
            return redirect()->to('admin');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('username', $username)->first();

        // Pesan dibuat sama untuk username maupun password yang salah,
        // supaya tidak membocorkan username mana yang terdaftar.
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate();
        session()->set('user', [
            'id'       => $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);

        $tujuan = session()->get('redirect_to') ?? site_url('admin');
        session()->remove('redirect_to');

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login')->with('success', 'Anda sudah logout.');
    }
}
