# ShopEase — PBKK Pertemuan 12 (Product Management)

Nama: Nabila Shafa Rahayu · NRP: 5025241150

Lanjutan ShopEase Pertemuan 11: CRUD kategori dan produk, upload banyak gambar per produk, pencarian dan filter,
inventori dengan riwayat stok, dashboard produk, dan etalase yang membaca produk dari database.
CodeIgniter 4.7.7 + MySQL/MariaDB.

## Menjalankan

1. Buat database kosong `db_shopease` (XAMPP: root tanpa password). Koneksi ada di `.env`.
   Bila sudah punya `db_shopease` dari Pertemuan 11, cukup lanjutkan ke langkah 2.
2. Buat tabel dan data contoh:
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   Seeder menyalin gambar contoh dari `app/Database/Seeds/gambar` ke `public/uploads/products`.
   Untuk mengulang dari awal: `php spark migrate:refresh` lalu seeder yang sama.
3. `php spark serve`, buka http://localhost:8080.

## Akun uji

| Email | Password | Peran |
| --- | --- | --- |
| admin@shopease.test | admin12345 | admin |
| operator@shopease.test | operator12345 | operator |
| rani@example.com | rani12345 | customer |
