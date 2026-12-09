# ShopEase — PBKK Pertemuan 10 (Routing, Controller, View)

Nama: Nabila Shafa Rahayu · NRP: 5025241150

Halaman depan toko online fiktif ShopEase dengan CodeIgniter 4.7.7. Model dan database belum dipakai; data produk ada di `app/Config/Toko.php`.

## Menjalankan

```bash
# PHP 8.2+ dengan ekstensi intl dan mbstring
php spark serve
```

Buka http://localhost:8080.

## Route

| Method | URL | Handler |
| --- | --- | --- |
| GET | `/` | `HomeController::index` |
| GET | `/about` | `HomeController::about` |
| GET | `/contact` | `ContactController::index` |
| POST | `/contact` | `ContactController::send` |
| GET | `/produk` | `ProdukController::index` |
| GET | `/produk/(:segment)` | `ProdukController::detail/$1` |

Pesan dari formulir kontak tersimpan di `writable/pesan/kontak.jsonl`.
