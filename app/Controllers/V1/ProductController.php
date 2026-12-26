<?php

namespace App\Controllers\V1;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProductModel;

class ProductController extends Controller
{
    use ResponseTrait;

    public function show($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        return $product ? $this->respond($product) : $this->failNotFound();
    }
}
