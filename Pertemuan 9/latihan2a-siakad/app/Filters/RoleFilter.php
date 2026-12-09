<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi akses berdasarkan peran.
 * Contoh pemakaian di Routes.php: ['filter' => 'role:admin'] atau 'role:admin,dosen'.
 * Pemeriksaan dilakukan di server, jadi membuka URL secara langsung tetap ditolak (403).
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! $user) {
            if (strtolower($request->getMethod()) === 'get') {
                session()->set('redirect_to', current_url(true)->__toString());
            }

            return redirect()->to(site_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $izin = $arguments ?? [];

        if ($izin !== [] && ! in_array($user['role'], $izin, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/403', ['user' => $user]));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
