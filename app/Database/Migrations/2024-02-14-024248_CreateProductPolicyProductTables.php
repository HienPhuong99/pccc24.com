<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductPolicyProductTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'null' => true,
            ],

            'product_policy_id' => [
                'type' => 'INT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('product_policy_products');
    }

    public function down()
    {
        $this->forge->dropTable('product_policy_products');
    }
}
