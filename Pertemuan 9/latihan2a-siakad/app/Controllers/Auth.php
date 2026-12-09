<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return user() ? redirect()->to('/') : view('auth/login');
    }

    public function attempt()
    {
        $user = (new UserModel())->where('username', trim((string) $this->request->getPost('username')))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // Simpan id dosen/mahasiswa di session agar setiap halaman tidak perlu mencarinya lagi
        $profil = match ($user['role']) {
            'dosen'     => (new DosenModel())->byUser((int) $user['id']),
            'mahasiswa' => (new MahasiswaModel())->byUser((int) $user['id']),
            default     => null,
        };

        session()->regenerate();
        session()->set('user', [
            'id'        => (int) $user['id'],
            'username'  => $user['username'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
            'profil_id' => $profil ? (int) $profil['id'] : null,
        ]);

        $tujuan = session()->get('redirect_to') ?? site_url('/');
        session()->remove('redirect_to');

        return redirect()->to($tujuan);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login');
    }
}
