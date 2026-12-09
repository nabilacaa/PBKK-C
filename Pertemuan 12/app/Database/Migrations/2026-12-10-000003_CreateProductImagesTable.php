<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductImagesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_image'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_product' => ['type' => 'INT', 'unsigned' => true],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'is_primary' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_image', true);
        $this->forge->addKey('id_product');
        // Baris gambar ikut terhapus saat produknya dihapus (CASCADE). Berkas fisiknya dihapus oleh controller.
        $this->forge->addForeignKey('id_product', 'products', 'id_product', 'CASCADE', 'CASCADE', 'fk_images_product');
        $this->forge->createTable('product_images', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('product_images', true);
    }
}
