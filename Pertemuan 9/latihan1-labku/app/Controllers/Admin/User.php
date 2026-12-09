<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

/** Kelola akun pengguna. Seluruh route-nya dijaga filter role:admin. */
class User extends BaseController
{
    public function index()
    {
        return view('admin/user/index', [
            'title' => 'Kelola User',
            'users' => (new UserModel())->orderBy('role')->orderBy('nama')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/user/form', ['title' => 'Tambah User']);
    }

    public function create()
    {
        $rules = [
            'nama'       => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'username'   => ['label' => 'Username', 'rules' => 'required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username]'],
            'password'   => ['label' => 'Password', 'rules' => 'required|min_length[8]'],
            'konfirmasi' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
            'role'       => ['label' => 'Peran', 'rules' => 'required|in_list[admin,asisten]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert($this->request->getPost(['nama', 'username', 'password', 'role']));

        return redirect()->to('admin/users')->with('success', 'Akun berhasil dibuat.');
    }

    public function delete(int $id)
    {
        if ($id === (int) user('id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        (new UserModel())->delete($id);

        return redirect()->to('admin/users')->with('success', 'Akun berhasil dihapus.');
    }
}
