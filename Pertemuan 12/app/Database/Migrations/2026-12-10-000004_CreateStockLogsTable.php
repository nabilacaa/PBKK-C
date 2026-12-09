<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Riwayat perubahan stok (Inventory Management): siapa, kapan, berapa, dan alasannya.
 */
class CreateStockLogsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_log'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_product'  => ['type' => 'INT', 'unsigned' => true],
            'id_user'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'change'      => ['type' => 'INT'],
            'stock_after' => ['type' => 'INT', 'unsigned' => true],
            'note'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_log', true);
        $this->forge->addKey('id_product');
        $this->forge->addForeignKey('id_product', 'products', 'id_product', 'CASCADE', 'CASCADE', 'fk_logs_product');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'SET NULL', 'fk_logs_user');
        $this->forge->createTable('stock_logs', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('stock_logs', true);
    }
}
