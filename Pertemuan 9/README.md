# PBKK Pertemuan 9 — Framework CodeIgniter 4

Nama : Nabila Shafa Rahayu
NRP  : 5025241150

Latihan 1 dan 2 dikerjakan dengan **CodeIgniter 4.7.7**. Folder ini berisi tiga aplikasi terpisah:

| Folder | Soal | Isi | Peran |
|---|---|---|---|
| `latihan1-labku` | Latihan 1, bagian 1–7 | LabKu, inventaris alat laboratorium: halaman publik, template admin, CRUD alat, upload foto, login | admin, asisten |
| `latihan2a-siakad` | Latihan 2, soal 1 | SIAKAD: data master, kelas dan jadwal, KRS, input nilai, KHS, transkrip | admin, dosen, mahasiswa |
| `latihan2b-merchku` | Latihan 2, soal 2 | MerchKu, toko merchandise kampus: katalog, keranjang, checkout, pesanan | admin, pelanggan |

## Kebutuhan

- XAMPP (Apache + MySQL/MariaDB) dengan PHP 8.2 ke atas
- Ekstensi PHP `intl` dan `mbstring` aktif (di XAMPP: hapus tanda `;` di depan `extension=intl` pada `php.ini`)

## Cara menjalankan

1. Salin ketiga folder ke `C:\xampp\htdocs\`.
2. Nyalakan Apache dan MySQL dari XAMPP Control Panel.
3. Buat database kosong lewat phpMyAdmin: `ci4_labku`, `ci4_siakad`, dan `ci4_merchku`.
4. Di setiap folder aplikasi, jalankan:

   ```
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```

5. Buka di browser:
   - http://localhost/latihan1-labku/public/
   - http://localhost/latihan2a-siakad/public/
   - http://localhost/latihan2b-merchku/public/

Pengaturan alamat aplikasi dan koneksi database ada di file `.env` masing-masing folder. Untuk membuat ulang database dari awal: `php spark migrate:refresh` lalu `php spark db:seed DatabaseSeeder`.

## Akun uji

| Aplikasi | Username / email | Password | Peran |
|---|---|---|---|
| LabKu | `admin` | `admin123` | admin |
| LabKu | `asisten` | `asisten123` | asisten |
| SIAKAD | `admin` | `admin123` | admin |
| SIAKAD | `0012088801` | `0012088801` | dosen |
| SIAKAD | `5025241001` | `5025241001` | mahasiswa |
| MerchKu | `admin@merchku.test` | `admin123` | admin |
| MerchKu | `sari@example.com` | `sari12345` | pelanggan |
| MerchKu | `raka@example.com` | `raka12345` | pelanggan |
