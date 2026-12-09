<?php

namespace App\Models;

use CodeIgniter\Model;

class AlatModel extends Model
{
    protected $table         = 'alat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'nama', 'slug', 'kategori', 'merek', 'jumlah', 'kondisi', 'lokasi', 'deskripsi', 'foto'];
    protected $useTimestamps = true;

    /**
     * Aturan validasi data alat. Aturan "kode unik" dan aturan file foto
     * ditambahkan di controller karena bergantung pada ID dan request.
     */
    protected $validationRules = [
        'kode'      => ['label' => 'Kode alat', 'rules' => 'required|regex_match[/^LAB-\d{3}$/]'],
        'nama'      => ['label' => 'Nama alat', 'rules' => 'required|min_length[3]|max_length[120]'],
        'kategori'  => ['label' => 'Kategori', 'rules' => 'required|in_list[Komputer,Jaringan,Elektronika,Mikrokontroler,Peripheral]'],
        'merek'     => ['label' => 'Merek', 'rules' => 'permit_empty|max_length[60]'],
        'jumlah'    => ['label' => 'Jumlah', 'rules' => 'required|is_natural|less_than_equal_to[999]'],
        'kondisi'   => ['label' => 'Kondisi', 'rules' => 'required|in_list[Baik,Rusak Ringan,Rusak Berat]'],
        'lokasi'    => ['label' => 'Lokasi', 'rules' => 'permit_empty|max_length[60]'],
        'deskripsi' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[1000]'],
    ];

    /** Pencarian berdasarkan kode, nama, atau merek, dengan filter kategori opsional. */
    public function cari(?string $q, ?string $kategori = null): self
    {
        if ($q !== null && $q !== '') {
            $this->groupStart()
                ->like('nama', $q)
                ->orLike('kode', $q)
                ->orLike('merek', $q)
                ->groupEnd();
        }

        if ($kategori !== null && $kategori !== '') {
            $this->where('kategori', $kategori);
        }

        return $this;
    }

    /** Ringkasan untuk dashboard. */
    public function ringkasan(): array
    {
        $db = $this->db;

        return [
            'jenis'  => $this->countAllResults(),
            'unit'   => (int) ($db->table($this->table)->selectSum('jumlah')->get()->getRow()->jumlah ?? 0),
            'rusak'  => $db->table($this->table)->where('kondisi !=', 'Baik')->countAllResults(),
            'per_kategori' => $db->table($this->table)
                ->select('kategori, COUNT(*) AS jenis, SUM(jumlah) AS unit')
                ->groupBy('kategori')
                ->orderBy('unit', 'DESC')
                ->get()->getResultArray(),
        ];
    }
}
