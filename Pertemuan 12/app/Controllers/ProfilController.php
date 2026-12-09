<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Profil pengguna yang sedang login (semua peran). Route dijaga filter 'auth'.
 */
class ProfilController extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    /**
     * GET /profil
     */
    public function index(): string
    {
        $user = $this->users->find(pengguna('id_user'));
        unset($user['password']);

        return view('profil/index', [
            'title'   => 'Profil Saya | ShopEase',
            'halaman' => 'profil',
            'user'    => $user,
        ]);
    }

    /**
     * POST /profil — ubah nama, nomor HP, dan alamat. Email dan peran tidak bisa diubah sendiri.
     */
    public function update(): RedirectResponse
    {
        $data = [
            'name'    => trim((string) $this->request->getPost('name')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'address' => trim((string) $this->request->getPost('address')),
        ];

        $aturan = [
            'name'    => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'phone'   => ['label' => 'Nomor HP', 'rules' => 'permit_empty|regex_match[/^(\+62|62|0)8[0-9]{7,11}$/]'],
            'address' => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[255]'],
        ];

        $pesan = ['phone' => ['regex_match' => 'Nomor HP harus diawali 08, 62, atau +62 dan berisi 10–14 digit.']];

        if (! $this->validateData($data, $aturan, $pesan)) {
            return redirect()->to('profil')->with('galat', $this->validator->getErrors())->with('lama', $data);
        }

        $this->users->update(pengguna('id_user'), [
            'name'    => $data['name'],
            'phone'   => $data['phone'] !== '' ? $data['phone'] : null,
            'address' => $data['address'] !== '' ? $data['address'] : null,
        ]);

        // Nama di navbar dibaca dari session, jadi ikut diperbarui.
        session()->set('name', $data['name']);

        return redirect()->to('profil')->with('sukses', 'Profil berhasil diperbarui.');
    }

    /**
     * POST /profil/password — ganti password dengan memasukkan password lama.
     */
    public function password(): RedirectResponse
    {
        $data = [
            'password_lama'    => (string) $this->request->getPost('password_lama'),
            'password_baru'    => (string) $this->request->getPost('password_baru'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $aturan = [
            'password_lama'    => ['label' => 'Password lama', 'rules' => 'required'],
            'password_baru'    => ['label' => 'Password baru', 'rules' => 'required|min_length[8]|max_length[72]|differs[password_lama]'],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password_baru]'],
        ];

        $pesan = [
            'password_baru'    => ['differs' => 'Password baru harus berbeda dari password lama.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak sama dengan password baru.'],
        ];

        if (! $this->validateData($data, $aturan, $pesan)) {
            return redirect()->to('profil#password')->with('galat', $this->validator->getErrors());
        }

        $user = $this->users->find(pengguna('id_user'));

        if (! password_verify($data['password_lama'], $user['password'])) {
            return redirect()->to('profil#password')->with('galat', ['password_lama' => 'Password lama salah.']);
        }

        $this->users->update($user['id_user'], ['password' => $data['password_baru']]);
        session()->regenerate(true);

        return redirect()->to('profil')->with('sukses', 'Password berhasil diganti.');
    }
}
