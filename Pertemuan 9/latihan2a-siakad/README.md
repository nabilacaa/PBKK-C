# SIAKAD — Latihan 2a (CodeIgniter 4)

Sistem informasi akademik dengan tiga peran: admin, dosen, dan mahasiswa.

- Pengaturan akademik (periode aktif, batas SKS, bobot nilai, skala huruf): `app/Config/Akademik.php`
- Aturan KRS dan penyimpanan nilai: `app/Models/KrsModel.php`
- Cek jadwal bentrok dosen/ruang: `app/Models/KelasModel.php`
- Perhitungan nilai akhir, huruf, IPS/IPK: `app/Libraries/Penilaian.php`

Database: `ci4_siakad`. Akun uji: `admin / admin123`, dosen `0012088801 / 0012088801`, mahasiswa `5025241001 / 5025241001`.
Password awal dosen dan mahasiswa sama dengan NIDN/NRP.

```
php spark migrate
php spark db:seed DatabaseSeeder
```
