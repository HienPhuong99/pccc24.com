<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDescriptionToCategoryTable extends Migration
{
    public function up()
    {
        $fields = [
            'description' => ['type' => 'TEXT'],
        ];
        $this->forge->addColumn('categories', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('categories', 'description');
    }
}
