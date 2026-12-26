<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Admin extends Seeder
{
    public function run()
    {
        //
        $userModel = new \App\Models\UserModel();
        $data = [
            'name' => 'Admin',
            'email'    => 'admin@pccc24.com',
            'password' => password_hash('123456aA@', PASSWORD_BCRYPT),
        ];

        // Inserts data and returns inserted row's primary key
        $userModel->insert($data);
    }
}
