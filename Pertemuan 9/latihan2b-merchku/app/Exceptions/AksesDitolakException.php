<?php

namespace App\Exceptions;

use CodeIgniter\Exceptions\HTTPExceptionInterface;
use RuntimeException;

/**
 * Dilempar ketika pengguna sudah login tetapi membuka data milik orang lain.
 * Kode 403 membuat CodeIgniter menampilkan app/Views/errors/html/error_403.php.
 */
class AksesDitolakException extends RuntimeException implements HTTPExceptionInterface
{
    public function __construct(string $message = 'Anda tidak memiliki izin untuk membuka halaman ini.')
    {
        parent::__construct($message, 403);
    }
}
