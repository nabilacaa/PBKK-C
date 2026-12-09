<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Lima tabel toko: users, kategori, produk, pesanan, pesanan_item.
 * pesanan_item menyimpan salinan nama dan harga produk saat pesanan dibuat,
 * sehingga perubahan produk sesudahnya tidak mengubah riwayat pesanan.
 */
class CreateTokoTables extends Migration
{
    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $ts = ['created_at' => ['type' => 'DATETIME', 'null' => true], 'updated_at' => ['type' => 'DATETIME', 'null' => true]];

        $this->forge->addField(['id' => $id,
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'telepon'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'alamat'   => ['type' => 'TEXT', 'null' => true],
            'role'     => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'pelanggan'],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        $this->forge->addField(['id' => $id,
            'nama' => ['type' => 'VARCHAR', 'constraint' => 50],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 60],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('kategori');

        $this->forge->addField(['id' => $id,
            'kategori_id' => ['type' => 'INT', 'unsigned' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'harga'       => ['type' => 'INT', 'unsigned' => true],
            'stok'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'foto'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'aktif'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('produk');

        $this->forge->addField(['id' => $id,
            'kode'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'user_id'       => ['type' => 'INT', 'unsigned' => true],
            'nama_penerima' => ['type' => 'VARCHAR', 'constraint' => 100],
            'telepon'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat'        => ['type' => 'TEXT'],
            'metode_bayar'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'catatan'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'subtotal'      => ['type' => 'INT', 'unsigned' => true],
            'ongkir'        => ['type' => 'INT', 'unsigned' => true],
            'total'         => ['type' => 'INT', 'unsigned' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 15, 'default' => 'baru'],
            'bukti_bayar'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'resi'          => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
        ] + $ts);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('pesanan');

        $this->forge->addField(['id' => $id,
            'pesanan_id'  => ['type' => 'INT', 'unsigned' => true],
            'produk_id'   => ['type' => 'INT', 'unsigned' => true],
            'nama_produk' => ['type' => 'VARCHAR', 'constraint' => 100],
            'harga'       => ['type' => 'INT', 'unsigned' => true],
            'qty'         => ['type' => 'INT', 'unsigned' => true],
            'subtotal'    => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('pesanan_item');
    }

    public function down()
    {
        foreach (['pesanan_item', 'pesanan', 'produk', 'kategori', 'users'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
