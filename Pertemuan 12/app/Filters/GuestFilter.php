<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Halaman khusus tamu (login dan register).
 * Pengguna yang sudah login diarahkan ke halaman awal perannya.
 */
class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper(['url', 'auth']);

        if (sudah_login()) {
            return redirect()->to(halaman_peran(pengguna('role')))
                ->with('info', 'Kamu sudah masuk sebagai ' . pengguna('name') . '.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
