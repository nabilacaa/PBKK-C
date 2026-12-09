<?php

namespace App\Models;

use App\Libraries\Penilaian;
use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $returnType    = 'array';
    protected $allowedFields = ['mahasiswa_id', 'kelas_id', 'nilai_tugas', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'nilai_huruf'];
    protected $useTimestamps = true;

    /** Baris KRS seorang mahasiswa, digabung dengan data kelas dan mata kuliah. */
    public function milik(int $mahasiswaId, ?string $periode = null): array
    {
        $this->select('krs.*, k.periode, k.nama_kelas, k.hari, k.jam_mulai, k.jam_selesai, k.ruang, k.matakuliah_id,
                mk.kode, mk.nama AS matakuliah, mk.sks, d.nama AS dosen')
            ->join('kelas k', 'k.id = krs.kelas_id')
            ->join('matakuliah mk', 'mk.id = k.matakuliah_id')
            ->join('dosen d', 'd.id = k.dosen_id')
            ->where('krs.mahasiswa_id', $mahasiswaId);

        if ($periode !== null) {
            $this->where('k.periode', $periode);
        }

        return $this->orderBy('k.periode')->orderBy('mk.kode')->findAll();
    }

    /**
     * Mengambil satu kelas untuk mahasiswa.
     * Mengembalikan null bila berhasil, atau kalimat alasan penolakan.
     * Seluruh pemeriksaan dan penyimpanan dijalankan dalam satu transaksi.
     */
    public function ambil(int $mahasiswaId, int $kelasId): ?string
    {
        $cfg = config('Akademik');
        $db  = $this->db;

        $db->transBegin();

        try {
            // Baris kelas dikunci sampai transaksi selesai, sehingga dua mahasiswa
            // yang berebut kursi terakhir tidak bisa sama-sama lolos cek kuota.
            $kelas = $db->query(
                'SELECT k.*, mk.nama AS matakuliah, mk.sks FROM kelas k
                 JOIN matakuliah mk ON mk.id = k.matakuliah_id
                 WHERE k.id = ? FOR UPDATE',
                [$kelasId]
            )->getRowArray();

            $alasan = match (true) {
                $kelas === null                         => 'Kelas tidak ditemukan.',
                ! $cfg->krsDibuka                       => 'Masa pengisian KRS sudah ditutup.',
                $kelas['periode'] !== $cfg->periodeAktif => 'Kelas ini bukan kelas periode aktif.',
                default                                 => $this->cekAturan($mahasiswaId, $kelas),
            };

            if ($alasan !== null) {
                $db->transRollback();

                return $alasan;
            }

            $this->insert(['mahasiswa_id' => $mahasiswaId, 'kelas_id' => $kelasId]);
            $db->transCommit();

            return null;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Ambil KRS gagal: ' . $e->getMessage());

            return 'KRS gagal disimpan. Silakan coba lagi.';
        }
    }

    /** Aturan KRS yang bergantung pada data mahasiswa. */
    private function cekAturan(int $mahasiswaId, array $kelas): ?string
    {
        $cfg   = config('Akademik');
        $aktif = $this->milik($mahasiswaId, $cfg->periodeAktif);

        foreach ($aktif as $r) {
            if ((int) $r['kelas_id'] === (int) $kelas['id']) {
                return "Kelas {$kelas['matakuliah']} {$kelas['nama_kelas']} sudah ada di KRS Anda.";
            }
            if ((int) $r['matakuliah_id'] === (int) $kelas['matakuliah_id']) {
                return "Mata kuliah {$kelas['matakuliah']} sudah diambil di kelas {$r['nama_kelas']}.";
            }
        }

        // Mata kuliah yang sudah lulus di periode sebelumnya tidak boleh diambil lagi
        $lulus = $this->db->table('krs')
            ->join('kelas k', 'k.id = krs.kelas_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->where('k.matakuliah_id', $kelas['matakuliah_id'])
            ->whereIn('krs.nilai_huruf', $cfg->hurufLulus)
            ->countAllResults();
        if ($lulus > 0) {
            return "Mata kuliah {$kelas['matakuliah']} sudah pernah Anda luluskan.";
        }

        $peserta = $this->db->table('krs')->where('kelas_id', $kelas['id'])->countAllResults();
        if ($peserta >= (int) $kelas['kuota']) {
            return "Kuota kelas {$kelas['matakuliah']} {$kelas['nama_kelas']} sudah penuh ({$kelas['kuota']} mahasiswa).";
        }

        foreach ($aktif as $r) {
            if ($r['hari'] === $kelas['hari'] && $r['jam_mulai'] < $kelas['jam_selesai'] && $kelas['jam_mulai'] < $r['jam_selesai']) {
                return sprintf(
                    'Jadwal bentrok dengan %s (%s %s–%s).',
                    $r['matakuliah'], $r['hari'], substr($r['jam_mulai'], 0, 5), substr($r['jam_selesai'], 0, 5)
                );
            }
        }

        $total = array_sum(array_column($aktif, 'sks')) + (int) $kelas['sks'];
        if ($total > $cfg->maksSks) {
            return "Total SKS menjadi {$total}, melebihi batas {$cfg->maksSks} SKS.";
        }

        return null;
    }

    /** Membatalkan kelas di KRS periode aktif. Kelas yang sudah bernilai tidak bisa dibatalkan. */
    public function batal(int $mahasiswaId, int $krsId): ?string
    {
        $cfg = config('Akademik');
        $r   = $this->select('krs.*, k.periode, mk.nama AS matakuliah')
            ->join('kelas k', 'k.id = krs.kelas_id')
            ->join('matakuliah mk', 'mk.id = k.matakuliah_id')
            ->where('krs.id', $krsId)
            ->where('krs.mahasiswa_id', $mahasiswaId)   // hanya KRS milik sendiri
            ->first();

        return match (true) {
            $r === null                         => 'Data KRS tidak ditemukan.',
            ! $cfg->krsDibuka                   => 'Masa pengisian KRS sudah ditutup.',
            $r['periode'] !== $cfg->periodeAktif => 'Hanya KRS periode aktif yang bisa dibatalkan.',
            $r['nilai_huruf'] !== null          => "{$r['matakuliah']} sudah bernilai dan tidak bisa dibatalkan.",
            default                             => $this->delete($krsId) ? null : 'Pembatalan gagal.',
        };
    }

    /** Peserta sebuah kelas, untuk halaman input nilai dosen. */
    public function peserta(int $kelasId): array
    {
        return $this->select('krs.*, m.nrp, m.nama, m.prodi')
            ->join('mahasiswa m', 'm.id = krs.mahasiswa_id')
            ->where('krs.kelas_id', $kelasId)
            ->orderBy('m.nrp')
            ->findAll();
    }

    /**
     * Menyimpan nilai satu kelas secara atomik.
     * Bila satu baris tidak valid, tidak ada nilai yang tersimpan.
     *
     * @param array<int, array{tugas:string, uts:string, uas:string}> $input kunci = id krs
     *
     * @return array<int, string> daftar galat per id krs (kosong bila berhasil)
     */
    public function simpanNilai(int $kelasId, array $input): array
    {
        $peserta = array_column($this->peserta($kelasId), null, 'id');
        $galat   = [];
        $baris   = [];

        foreach ($input as $krsId => $n) {
            $krsId = (int) $krsId;
            if (! isset($peserta[$krsId])) {
                $galat[$krsId] = 'Mahasiswa bukan peserta kelas ini.';
                continue;
            }

            $kosong = array_filter([$n['tugas'] ?? '', $n['uts'] ?? '', $n['uas'] ?? ''], static fn ($v) => trim((string) $v) === '');
            if (count($kosong) === 3) {
                continue;   // baris yang belum diisi dilewati
            }

            foreach (['tugas' => 'Tugas', 'uts' => 'UTS', 'uas' => 'UAS'] as $k => $label) {
                $v = trim((string) ($n[$k] ?? ''));
                if ($v === '' || ! is_numeric($v) || $v < 0 || $v > 100) {
                    $galat[$krsId] = "{$peserta[$krsId]['nrp']}: nilai {$label} harus angka 0–100.";
                    continue 2;
                }
            }

            $akhir         = Penilaian::nilaiAkhir((float) $n['tugas'], (float) $n['uts'], (float) $n['uas']);
            $baris[$krsId] = [
                'nilai_tugas' => $n['tugas'], 'nilai_uts' => $n['uts'], 'nilai_uas' => $n['uas'],
                'nilai_akhir' => $akhir, 'nilai_huruf' => Penilaian::konversi($akhir)[0],
            ];
        }

        if ($galat !== []) {
            return $galat;
        }

        $this->db->transStart();
        foreach ($baris as $krsId => $data) {
            $this->update($krsId, $data);
        }
        $this->db->transComplete();

        return $this->db->transStatus() ? [] : [0 => 'Nilai gagal disimpan.'];
    }
}
