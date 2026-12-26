<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateProductTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],
            'category_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'price' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'supplier_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'image_url' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],
            'content' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'small_content' => [
                'type' => 'VARCHAR',
                'constraint' => '1024',
                'null' => true
            ],
            'popular' => [
                'type' => 'BOOLEAN',
                'null' => true,
            ],
            'youtube_video' => [
                'type' => 'VARCHAR',
                'constraint' => '1024',
                'null' => true
            ],
            'comment' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'point' => [
                'type' => 'FLOAT',
                'unsigned' => true,
                'null' => true
            ],
            'catalog_url' => [
                'type' => 'VARCHAR',
                'constraint' => '1024',
                'null' => true
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
