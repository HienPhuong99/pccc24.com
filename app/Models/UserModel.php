<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $returnType    = \App\Entities\User::class;
    protected $allowedFields = ['name', 'email', 'password'];
}
