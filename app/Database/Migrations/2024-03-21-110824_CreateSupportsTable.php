<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSupportsTable extends Migration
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
            'content' => [
                'type' => 'VARCHAR',
                'constraint' => '1024',
            ],
            'support_type' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true
            ],
            'image_url' => [
                'type' => 'VARCHAR',
                'constraint' => '1024',
                'null' => true
            ],
            'sorted' => [
                'type' => 'INT',
                'null' => true
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('supports');
    }

    public function down()
    {
        $this->forge->dropTable('supports');
    }
}
