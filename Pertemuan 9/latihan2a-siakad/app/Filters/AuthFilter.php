<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Menolak pengunjung yang belum login.
 * Alamat yang dituju disimpan di session agar setelah login pengguna
 * langsung dikembalikan ke halaman tersebut.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('user')) {
            if (strtolower($request->getMethod()) === 'get') {
                session()->set('redirect_to', current_url(true)->__toString());
            }

            return redirect()->to(site_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
