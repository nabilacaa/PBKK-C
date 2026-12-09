<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Identitas laboratorium ditulis di satu tempat.
 * Nilainya otomatis tampil di beranda, About, Contact, footer, dan panel admin.
 */
class Lab extends BaseConfig
{
    public string $nama       = 'LabKu';
    public string $tagline    = 'Sistem Inventaris Laboratorium';
    public string $lab        = 'Laboratorium Pemrograman';
    public string $instansi   = 'Departemen Teknik Informatika ITS';
    public string $alamat     = 'Gedung Teknik Informatika, Kampus ITS Sukolilo, Surabaya';
    public string $email      = 'labku@example.com';
    public string $telepon    = '(031) 000-0000';
    public string $jamLayanan = 'Senin–Jumat, 08.00–16.00 WIB';

    /** Pilihan tetap untuk form dan filter katalog. */
    public array $kategori = ['Komputer', 'Jaringan', 'Elektronika', 'Mikrokontroler', 'Peripheral'];
    public array $kondisi  = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
}
