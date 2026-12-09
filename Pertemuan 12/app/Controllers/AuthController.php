<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    /** Batas percobaan login per email per alamat IP dalam satu menit. */
    private const BATAS_PERCOBAAN = 5;

    /**
     * Hash acak untuk email yang tidak terdaftar, supaya password_verify() tetap dijalankan
     * dan waktu respons tidak membedakan email terdaftar dan tidak terdaftar.
     */
    private const HASH_PENGGANTI = '$2y$10$wKDdWuGjU25GN/ig4uYeLe8nYG2rE3rs/D.p0EUzWXzmO8QybSLbC';

    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    /**
     * GET /register
     */
    public function register(): string
    {
        return view('auth/register', ['title' => 'Daftar Akun | ShopEase']);
    }

    /**
     * POST /register
     */
    public function store(): RedirectResponse
    {
        $data = [
            'name'             => trim((string) $this->request->getPost('name')),
            'email'            => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'            => trim((string) $this->request->getPost('phone')),
            'address'          => trim((string) $this->request->getPost('address')),
            'password'         => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $aturan = [
            'name'             => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]|is_unique[users.email]'],
            'phone'            => ['label' => 'Nomor HP', 'rules' => 'permit_empty|regex_match[/^(\+62|62|0)8[0-9]{7,11}$/]'],
            'address'          => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[255]'],
            'password'         => ['label' => 'Password', 'rules' => 'required|min_length[8]|max_length[72]'],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];

        $pesan = [
            'email'            => ['is_unique' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.'],
            'phone'            => ['regex_match' => 'Nomor HP harus diawali 08, 62, atau +62 dan berisi 10–14 digit.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak sama dengan password.'],
        ];

        if (! $this->validateData($data, $aturan, $pesan)) {
            return redirect()->to('register')
                ->with('galat', $this->validator->getErrors())
                ->with('lama', $this->tanpaPassword($data));
        }

        $this->users->insert([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] !== '' ? $data['phone'] : null,
            'address'  => $data['address'] !== '' ? $data['address'] : null,
            'password' => $data['password'],   // di-hash oleh UserModel::hashPassword()
            'role'     => 'customer',           // peran akun baru ditentukan server, bukan dari form
        ]);

        return redirect()->to('login')
            ->with('sukses', 'Akun berhasil dibuat. Silakan masuk dengan email dan password yang baru didaftarkan.')
            ->with('lama', ['email' => $data['email']]);
    }

    /**
     * GET /login
     */
    public function login(): string
    {
        return view('auth/login', ['title' => 'Masuk | ShopEase']);
    }

    /**
     * POST /login
     */
    public function authenticate(): RedirectResponse
    {
        $data = [
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
        ];

        $aturan = [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email'],
            'password' => ['label' => 'Password', 'rules' => 'required'],
        ];

        if (! $this->validateData($data, $aturan)) {
            return redirect()->to('login')
                ->with('galat', $this->validator->getErrors())
                ->with('lama', ['email' => $data['email']]);
        }

        // Pembatasan percobaan: token bucket per kombinasi IP + email.
        $throttler = service('throttler');
        $kunci     = 'login_' . md5($this->request->getIPAddress() . '|' . $data['email']);

        if (! $throttler->check($kunci, self::BATAS_PERCOBAAN, MINUTE)) {
            return redirect()->to('login')
                ->with('peringatan', 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.')
                ->with('lama', ['email' => $data['email']]);
        }

        $user  = $this->users->cariEmail($data['email']);
        $cocok = password_verify($data['password'], $user['password'] ?? self::HASH_PENGGANTI) && $user !== null;

        if (! $cocok) {
            return redirect()->to('login')
                ->with('peringatan', 'Email atau password salah.')
                ->with('lama', ['email' => $data['email']]);
        }

        $throttler->remove($kunci);
        simpan_sesi($user);

        // Kembali ke halaman yang tadi diminta (jika ada), atau ke halaman awal peran.
        $tujuan = session('tujuan_login') ?? site_url(halaman_peran($user['role']));
        session()->remove('tujuan_login');

        return redirect()->to($tujuan)->with('sukses', 'Halo, ' . $user['name'] . '. Kamu berhasil masuk.');
    }

    /**
     * POST /logout
     */
    public function logout(): RedirectResponse
    {
        // session()->destroy() tidak dipakai karena ikut menghapus flashdata pesan sukses.
        session()->remove(['isLoggedIn', 'id_user', 'name', 'email', 'role', 'tujuan_login']);
        session()->regenerate(true);

        return redirect()->to('login')->with('sukses', 'Kamu sudah keluar. Sampai jumpa lagi.');
    }

    /**
     * Isian lama yang dikembalikan ke form. Password tidak pernah ikut disimpan di session.
     */
    private function tanpaPassword(array $data): array
    {
        unset($data['password'], $data['password_confirm']);

        return $data;
    }
}
