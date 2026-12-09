# LabKu — Latihan 1 (CodeIgniter 4)

Aplikasi inventaris alat laboratorium. Ketujuh bagian Latihan 1 dikerjakan bertahap dalam satu aplikasi.

| Bagian | Letak di kode |
|---|---|
| 1. Instalasi dan konfigurasi | `.env`, `app/Config/App.php`, `app/Database/Migrations`, `app/Database/Seeds` |
| 2. Router dan controller | `app/Config/Routes.php`, `app/Controllers/Pages.php`, `app/Controllers/Alat.php` |
| 3. View dengan Bootstrap | `app/Views/layouts/public.php`, `app/Views/pages`, `app/Views/alat` |
| 4. Template SB Admin 2 | `public/assets/sb-admin-2`, `app/Views/layouts/admin.php`, `app/Views/partials` |
| 5. Model dan CRUD | `app/Models/AlatModel.php`, `app/Controllers/Admin/Alat.php` |
| 6. Upload file | `Admin\Alat::simpanFoto()`, `public/uploads/alat` |
| 7. Hak akses | `app/Controllers/Auth.php`, `app/Filters/AuthFilter.php`, `app/Filters/RoleFilter.php` |

Database: `ci4_labku`. Akun uji: `admin / admin123`, `asisten / asisten123`.

```
php spark migrate
php spark db:seed DatabaseSeeder
```
