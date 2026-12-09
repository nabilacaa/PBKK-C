<?php

/**
 * Menampilkan pesan galat per kolom.
 * Controller mengirim galat lewat ->with('errors', [...]) sehingga tersimpan sebagai flashdata.
 */
if (! function_exists('err')) {
    function err(string $field): string
    {
        $errors = session('errors') ?? [];

        return isset($errors[$field])
            ? '<div class="invalid-feedback d-block">' . esc($errors[$field]) . '</div>'
            : '';
    }
}

if (! function_exists('invalid')) {
    /** Kelas Bootstrap "is-invalid" bila kolom tersebut punya galat. */
    function invalid(string $field): string
    {
        return isset((session('errors') ?? [])[$field]) ? ' is-invalid' : '';
    }
}
