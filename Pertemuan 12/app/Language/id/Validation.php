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
    'is_unique'   => '{field} sudah dipakai.',
    'matches'     => '{field} tidak sama dengan {param}.',
    'differs'     => '{field} harus berbeda dari {param}.',
    'regex_match' => 'Format {field} tidak sesuai.',
    'is_not_unique'         => '{field} yang dipilih tidak ada.',
    'is_natural'            => '{field} harus berupa bilangan bulat 0 atau lebih.',
    'is_natural_no_zero'    => '{field} harus berupa bilangan bulat lebih dari 0.',
    'integer'               => '{field} harus berupa bilangan bulat.',
    'less_than_equal_to'    => '{field} maksimal {param}.',
    'greater_than_equal_to' => '{field} minimal {param}.',
    'not_in_list'           => '{field} tidak boleh {param}.',
    'uploaded'              => '{field} wajib diunggah.',
    'is_image'              => '{field} harus berupa gambar.',
    'mime_in'               => 'Jenis berkas {field} tidak didukung.',
    'ext_in'                => 'Ekstensi berkas {field} tidak didukung.',
    'max_size'              => 'Ukuran {field} terlalu besar.',
    'max_dims'              => 'Dimensi {field} terlalu besar.',
];
