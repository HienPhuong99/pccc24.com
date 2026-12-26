<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSeoFieldsToArticlesAndServices extends Migration
{
    public function up()
    {
        $fields = [
            'canonical_url' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'default'    => null,
            ],
            'meta_robots_index' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'default'    => 'index',
            ],
            'meta_robots_follow' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'default'    => 'follow',
            ],
        ];

        $this->forge->addColumn('articles', $fields);
        $this->forge->addColumn('services', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('articles', ['canonical_url', 'meta_robots_index', 'meta_robots_follow']);
        $this->forge->dropColumn('services', ['canonical_url', 'meta_robots_index', 'meta_robots_follow']);
    }
}
