<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Kelola pengguna (Pertemuan 11), dipindah dari /admin ke /admin/users karena /admin kini menjadi Dashboard Product.
 * Route dijaga filter 'auth:admin'.
 */
class UserController extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    /**
     * GET /admin/users — ringkasan dan daftar pengguna, dengan filter peran: /admin/users?peran=customer
     */
    public function index(): string
    {
        $peran = (string) $this->request->getGet('peran');
        $peran = in_array($peran, UserModel::PERAN, true) ? $peran : null;

        return view('admin/users', [
            'title'      => 'Kelola Pengguna | ShopEase',
            'halaman'    => 'dashboard',
            'panel'      => 'pengguna',
            'jumlah'     => $this->users->jumlahPerPeran(),
            'pengguna'   => $this->users->daftar($peran),
            'peranAktif' => $peran,
        ]);
    }

    /**
     * POST /admin/users/{id}/peran — mengubah peran pengguna lain.
     */
    public function ubahPeran(int $id): RedirectResponse
    {
        $peran = (string) $this->request->getPost('role');

        if (! in_array($peran, UserModel::PERAN, true)) {
            return redirect()->back()->with('peringatan', 'Peran tidak dikenal.');
        }

        if ($id === (int) pengguna('id_user')) {
            return redirect()->back()->with('peringatan', 'Admin tidak bisa mengubah perannya sendiri.');
        }

        $user = $this->users->find($id);

        if ($user === null) {
            return redirect()->back()->with('peringatan', 'Pengguna tidak ditemukan.');
        }

        $this->users->update($id, ['role' => $peran]);

        return redirect()->back()->with('sukses', 'Peran ' . $user['name'] . ' diubah menjadi ' . label_peran($peran) . '.');
    }
}
