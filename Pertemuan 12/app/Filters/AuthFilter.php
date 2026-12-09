<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Menjaga halaman yang wajib login, dengan pembatasan peran opsional.
 *
 *   ['filter' => 'auth']                 semua pengguna yang sudah login
 *   ['filter' => 'auth:admin']           hanya admin
 *   ['filter' => 'auth:admin,operator']  admin atau operator
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper(['url', 'auth']);

        if (! sudah_login()) {
            // Simpan alamat tujuan (hanya GET) agar setelah login pengguna kembali ke halaman ini.
            if ($request->getMethod() === 'GET') {
                session()->set('tujuan_login', current_url());
            }

            return redirect()->to('login')->with('info', 'Silakan masuk dulu untuk membuka halaman tersebut.');
        }

        if (! empty($arguments) && ! in_array(pengguna('role'), $arguments, true)) {
            return redirect()->to(halaman_peran(pengguna('role')))
                ->with('peringatan', 'Akun ' . label_peran(pengguna('role')) . ' tidak punya akses ke halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Halaman yang dijaga tidak boleh disimpan cache browser,
        // supaya tombol Back setelah logout tidak menampilkan isi halaman lama.
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');

        return $response;
    }
}
