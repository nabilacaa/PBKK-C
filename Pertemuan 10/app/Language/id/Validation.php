<?php

/**
 * Pesan validasi Bahasa Indonesia.
 * Dipakai otomatis karena $defaultLocale di app/Config/App.php diisi 'id'.
 * Hanya aturan yang dipakai di ShopEase yang ditulis; sisanya kembali ke bawaan (en).
 */

return [
    'required'    => '{field} wajib diisi.',
    'min_length'  => '{field} minimal {param} karakter.',
    'max_length'  => '{field} maksimal {param} karakter.',
    'valid_email' => '{field} harus berupa alamat email yang valid.',
    'in_list'     => '{field} harus salah satu dari: {param}.',
    'alpha_space' => '{field} hanya boleh berisi huruf dan spasi.',
];
