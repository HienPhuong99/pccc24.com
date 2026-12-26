<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;

class AdminController extends AdminBaseController
{
    public function index(): string
    {
        return view('admin/admin/index');
    }
}
