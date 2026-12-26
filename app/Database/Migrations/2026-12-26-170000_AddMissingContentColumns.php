<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Các cột mã nguồn đang dùng nhưng trước đây được thêm tay trên máy chủ.
 * Chỉ thêm cột còn thiếu, nên chạy trên máy chủ thật không thay đổi gì.
 */
class AddMissingContentColumns extends Migration
{
    private const COLUMNS = [
        'products'           => ['sorted' => ['type' => 'INT', 'null' => true]],
        'services'           => ['sorted' => ['type' => 'INT', 'default' => 0]],
        'categories'         => [
            'home_sorted' => ['type' => 'INT', 'null' => true],
            'content'     => ['type' => 'TEXT', 'null' => true],
        ],
        'product_properties' => [
            'name'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'content' => ['type' => 'TEXT', 'null' => true],
        ],
    ];

    public function up()
    {
        foreach (self::COLUMNS as $table => $columns) {
            foreach ($columns as $name => $definition) {
                if (! $this->db->fieldExists($name, $table)) {
                    $this->forge->addColumn($table, [$name => $definition]);
                }
            }
        }
    }

    public function down()
    {
        // Không xóa cột: chúng có thể đã tồn tại và chứa dữ liệu từ trước migration này.
    }
}
