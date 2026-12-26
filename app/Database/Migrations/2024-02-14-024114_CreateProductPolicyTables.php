<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductPolicyTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'content' => [
                'type'       => 'TEXT'
            ],


            'image_url' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('product_policies');
    }

    public function down()
    {
        $this->forge->dropTable('product_policies');
    }
}
