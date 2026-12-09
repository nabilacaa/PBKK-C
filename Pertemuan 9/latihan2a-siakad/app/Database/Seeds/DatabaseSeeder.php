<?php

namespace App\Database\Seeds;

use App\Libraries\Penilaian;
use CodeIgniter\Database\Seeder;

/**
 * Data contoh SIAKAD.
 * Password awal setiap dosen dan mahasiswa sama dengan NIDN/NRP-nya.
 */
class DatabaseSeeder extends Seeder
{
    private string $now;

    public function run()
    {
        $this->now = date('Y-m-d H:i:s');

        $this->akun('admin', 'admin123', 'Admin Akademik', 'admin');

        // Dosen
        $dosen = [];
        foreach ([
            ['0012088801', 'Dr. Rina Kusuma, S.Kom., M.Kom.', 'rina@example.com'],
            ['0015078502', 'Budi Hartono, S.T., M.T.', 'budi@example.com'],
            ['0021099003', 'Dewi Lestari, S.Kom., M.Sc.', 'dewi@example.com'],
            ['0003118704', 'Agus Prasetyo, S.Kom., M.Kom.', 'agus@example.com'],
        ] as [$nidn, $nama, $email]) {
            $uid = $this->akun($nidn, $nidn, $nama, 'dosen');
            $this->db->table('dosen')->insert(['user_id' => $uid, 'nidn' => $nidn, 'nama' => $nama, 'email' => $email] + $this->ts());
            $dosen[$nidn] = $this->db->insertID();
        }
        [$rina, $budi, $dewi, $agus] = array_values($dosen);

        // Mahasiswa
        $mhs = [];
        foreach ([
            ['5025241001', 'Andi Pratama', 'Teknik Informatika', $rina],
            ['5025241002', 'Bella Safitri', 'Teknik Informatika', $rina],
            ['5025241003', 'Candra Wijaya', 'Teknik Informatika', $budi],
            ['5026241004', 'Dinda Maharani', 'Sistem Informasi', $dewi],
            ['5026241005', 'Eko Saputra', 'Sistem Informasi', $dewi],
            ['5027241006', 'Fajar Nugroho', 'Teknologi Informasi', $agus],
            ['5027241007', 'Gita Permata', 'Teknologi Informasi', $agus],
            ['5025241008', 'Hendra Kurniawan', 'Teknik Informatika', $budi],
        ] as [$nrp, $nama, $prodi, $wali]) {
            $uid = $this->akun($nrp, $nrp, $nama, 'mahasiswa');
            $this->db->table('mahasiswa')->insert(['user_id' => $uid, 'nrp' => $nrp, 'nama' => $nama, 'prodi' => $prodi, 'angkatan' => 2024, 'dosen_wali_id' => $wali] + $this->ts());
            $mhs[$nrp] = $this->db->insertID();
        }

        // Mata kuliah
        $mk = [];
        foreach ([
            ['IF184101', 'Dasar Pemrograman', 4, 1], ['IF184102', 'Matematika Diskrit', 3, 1],
            ['IF184201', 'Struktur Data', 4, 2], ['IF184202', 'Sistem Digital', 3, 2],
            ['IF184301', 'Basis Data', 4, 3], ['IF184302', 'Pemrograman Berorientasi Objek', 3, 3],
            ['IF184303', 'Jaringan Komputer', 4, 3], ['IF184304', 'Sistem Operasi', 3, 3],
            ['IF184305', 'Statistika', 3, 3], ['IF184306', 'Interaksi Manusia dan Komputer', 3, 3],
            ['IF184307', 'Kecerdasan Buatan', 3, 3], ['IF184308', 'Pemrograman Web', 3, 3],
            ['IF184309', 'Rekayasa Perangkat Lunak', 3, 3], ['IF184310', 'Teori Komputasi', 3, 3],
        ] as [$kode, $nama, $sks, $smt]) {
            $this->db->table('matakuliah')->insert(['kode' => $kode, 'nama' => $nama, 'sks' => $sks, 'semester' => $smt] + $this->ts());
            $mk[$kode] = $this->db->insertID();
        }

        // Kelas periode lalu (sudah bernilai)
        $k = [];
        $k['dp']  = $this->kelas($mk['IF184101'], $rina, '2025/2026 Gasal', 'A', 'Senin', '07:00', '10:20', 'R101', 40);
        $k['md']  = $this->kelas($mk['IF184102'], $budi, '2025/2026 Gasal', 'A', 'Rabu', '10:00', '12:30', 'R102', 40);
        $k['sd']  = $this->kelas($mk['IF184201'], $dewi, '2025/2026 Genap', 'A', 'Selasa', '07:00', '10:20', 'R101', 40);
        $k['sdg'] = $this->kelas($mk['IF184202'], $agus, '2025/2026 Genap', 'A', 'Kamis', '13:00', '15:30', 'R103', 40);

        // Kelas periode aktif
        $p = config('Akademik')->periodeAktif;
        $k['bdA'] = $this->kelas($mk['IF184301'], $rina, $p, 'A', 'Senin', '07:00', '09:30', 'R101', 40);
        $k['bdB'] = $this->kelas($mk['IF184301'], $dewi, $p, 'B', 'Senin', '10:00', '12:30', 'R102', 40);
        $k['pbo'] = $this->kelas($mk['IF184302'], $budi, $p, 'A', 'Selasa', '07:00', '09:30', 'R101', 40);
        $k['jk']  = $this->kelas($mk['IF184303'], $agus, $p, 'A', 'Selasa', '10:00', '12:30', 'Lab Jarkom', 30);
        $k['so']  = $this->kelas($mk['IF184304'], $budi, $p, 'A', 'Rabu', '07:00', '09:30', 'R103', 40);
        $k['st']  = $this->kelas($mk['IF184305'], $dewi, $p, 'A', 'Rabu', '08:00', '10:30', 'R104', 40);
        $k['imk'] = $this->kelas($mk['IF184306'], $rina, $p, 'A', 'Kamis', '13:00', '15:30', 'R101', 40);
        $k['ka']  = $this->kelas($mk['IF184307'], $agus, $p, 'A', 'Jumat', '08:00', '10:30', 'R102', 2);
        $k['web'] = $this->kelas($mk['IF184308'], $rina, $p, 'A', 'Kamis', '07:00', '09:30', 'Lab Pemrograman', 35);
        $k['rpl'] = $this->kelas($mk['IF184309'], $budi, $p, 'A', 'Jumat', '13:00', '15:30', 'R103', 40);
        $k['tk']  = $this->kelas($mk['IF184310'], $dewi, $p, 'A', 'Kamis', '10:00', '12:30', 'R104', 40);
        $k['sdA'] = $this->kelas($mk['IF184201'], $agus, $p, 'A', 'Rabu', '13:00', '16:20', 'R105', 40);

        // Riwayat nilai (tugas, UTS, UAS)
        $nilai = [
            '5025241001' => ['dp' => [90, 85, 88], 'md' => [80, 78, 75], 'sd' => [88, 86, 90], 'sdg' => [70, 65, 68]],
            '5025241002' => ['dp' => [75, 70, 72], 'md' => [60, 58, 62], 'sd' => [82, 80, 78], 'sdg' => [85, 88, 86]],
            '5025241003' => ['dp' => [65, 60, 58], 'md' => [45, 40, 38], 'sd' => [70, 72, 66], 'sdg' => [55, 52, 50]],
        ];
        foreach ($nilai as $nrp => $daftar) {
            foreach ($daftar as $kelas => [$t, $u, $a]) {
                $akhir = Penilaian::nilaiAkhir($t, $u, $a);
                $this->db->table('krs')->insert([
                    'mahasiswa_id' => $mhs[$nrp], 'kelas_id' => $k[$kelas],
                    'nilai_tugas' => $t, 'nilai_uts' => $u, 'nilai_uas' => $a,
                    'nilai_akhir' => $akhir, 'nilai_huruf' => Penilaian::konversi($akhir)[0],
                ] + $this->ts());
            }
        }

        // KRS periode aktif (belum bernilai)
        $ambil = [
            '5025241001' => ['bdA', 'pbo', 'jk', 'so', 'web'],
            '5025241002' => ['bdA', 'pbo', 'so', 'ka'],
            '5025241003' => ['bdA', 'jk', 'ka', 'imk'],
            '5026241004' => ['bdA', 'st', 'imk'],
            '5026241005' => ['bdB', 'st', 'rpl'],
            '5027241006' => ['bdB', 'jk', 'tk'],
            '5027241007' => ['bdA', 'web', 'rpl'],
        ];
        foreach ($ambil as $nrp => $daftar) {
            foreach ($daftar as $kelas) {
                $this->db->table('krs')->insert(['mahasiswa_id' => $mhs[$nrp], 'kelas_id' => $k[$kelas]] + $this->ts());
            }
        }
    }

    private function akun(string $username, string $password, string $nama, string $role): int
    {
        $this->db->table('users')->insert([
            'username' => $username, 'password' => password_hash($password, PASSWORD_DEFAULT),
            'nama' => $nama, 'role' => $role,
        ] + $this->ts());

        return $this->db->insertID();
    }

    private function kelas(int $mk, int $dosen, string $periode, string $nama, string $hari, string $mulai, string $selesai, string $ruang, int $kuota): int
    {
        $this->db->table('kelas')->insert([
            'matakuliah_id' => $mk, 'dosen_id' => $dosen, 'periode' => $periode, 'nama_kelas' => $nama,
            'hari' => $hari, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'ruang' => $ruang, 'kuota' => $kuota,
        ] + $this->ts());

        return $this->db->insertID();
    }

    private function ts(): array
    {
        return ['created_at' => $this->now, 'updated_at' => $this->now];
    }
}
