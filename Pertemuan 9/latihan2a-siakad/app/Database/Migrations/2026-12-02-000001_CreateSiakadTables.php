<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Enam tabel SIAKAD: users, dosen, mahasiswa, matakuliah, kelas, krs.
 * Kelas = mata kuliah yang dibuka pada satu periode oleh satu dosen.
 * Satu baris krs = satu mahasiswa mengambil satu kelas, sekaligus tempat menyimpan nilainya.
 */
class CreateSiakadTables extends Migration
{
    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $fk = ['type' => 'INT', 'unsigned' => true];
        $ts = ['created_at' => ['type' => 'DATETIME', 'null' => true], 'updated_at' => ['type' => 'DATETIME', 'null' => true]];

        // users: akun login untuk semua peran
        $this->forge->addField(['id' => $id,
            'username' => ['type' => 'VARCHAR', 'constraint' => 20],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'role'     => ['type' => 'VARCHAR', 'constraint' => 10],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users');

        // dosen
        $this->forge->addField(['id' => $id, 'user_id' => $fk,
            'nidn'  => ['type' => 'CHAR', 'constraint' => 10],
            'nama'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nidn');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dosen');

        // mahasiswa
        $this->forge->addField(['id' => $id, 'user_id' => $fk,
            'nrp'      => ['type' => 'CHAR', 'constraint' => 10],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'prodi'    => ['type' => 'VARCHAR', 'constraint' => 40],
            'angkatan' => ['type' => 'SMALLINT', 'unsigned' => true],
            'dosen_wali_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nrp');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('dosen_wali_id', 'dosen', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('mahasiswa');

        // matakuliah
        $this->forge->addField(['id' => $id,
            'kode'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'sks'      => ['type' => 'TINYINT', 'unsigned' => true],
            'semester' => ['type' => 'TINYINT', 'unsigned' => true],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('matakuliah');

        // kelas: tanpa CASCADE agar mata kuliah/dosen yang masih dipakai tidak bisa terhapus
        $this->forge->addField(['id' => $id, 'matakuliah_id' => $fk, 'dosen_id' => $fk,
            'periode'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_kelas'  => ['type' => 'VARCHAR', 'constraint' => 5],
            'hari'        => ['type' => 'VARCHAR', 'constraint' => 10],
            'jam_mulai'   => ['type' => 'TIME'],
            'jam_selesai' => ['type' => 'TIME'],
            'ruang'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'kuota'       => ['type' => 'SMALLINT', 'unsigned' => true],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['matakuliah_id', 'periode', 'nama_kelas']);
        $this->forge->addForeignKey('matakuliah_id', 'matakuliah', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('kelas');

        // krs: penghubung mahasiswa dan kelas + nilai
        $this->forge->addField(['id' => $id, 'mahasiswa_id' => $fk, 'kelas_id' => $fk,
            'nilai_tugas' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_uts'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_uas'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_akhir' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_huruf' => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['mahasiswa_id', 'kelas_id']);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('krs');
    }

    public function down()
    {
        foreach (['krs', 'kelas', 'matakuliah', 'mahasiswa', 'dosen', 'users'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
