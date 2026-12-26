<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductPropertyTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'property_id' => [
                'type'       => 'INT',
                'null' => true,
            ],
            'product_id' => [
                'type' => 'INT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('product_properties');
    }

    public function down()
    {
        $this->forge->dropTable('product_properties');
    }
}
