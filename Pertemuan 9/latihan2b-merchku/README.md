# MerchKu — Latihan 2b (CodeIgniter 4)

Toko online merchandise kampus dengan peran tamu, pelanggan, dan admin.

- Pengaturan toko (ongkir, batas gratis ongkir, rekening): `app/Config/Toko.php`
- Keranjang di session: `app/Libraries/Keranjang.php`
- Checkout dalam transaksi, stok atomik, alur status pesanan: `app/Models/PesananModel.php`
- Folder unggahan tidak bisa menjalankan PHP: `public/uploads/.htaccess`

Database: `ci4_merchku`. Akun uji: `admin@merchku.test / admin123`, pelanggan `sari@example.com / sari12345`.

```
php spark migrate
php spark db:seed DatabaseSeeder
```
