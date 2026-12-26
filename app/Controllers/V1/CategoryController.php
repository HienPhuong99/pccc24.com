<?php

namespace App\Controllers\V1;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use App\Models\CategoryModel;

class CategoryController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->findAll();
        $data = [
            'categories' => $categories
        ];
        return $this->respond($data);
    }
}
