<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAlat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode'       => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'kategori'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'merek'      => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'jumlah'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'kondisi'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Baik'],
            'lokasi'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'deskripsi'  => ['type' => 'TEXT', 'null' => true],
            'foto'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('alat');
    }

    public function down()
    {
        $this->forge->dropTable('alat');
    }
}
