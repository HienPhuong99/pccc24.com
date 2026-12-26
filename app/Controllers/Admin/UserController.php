<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;

class UserController extends AdminBaseController
{
    public function index(): string
    {
        return view('admin/users/index');
    }
}
