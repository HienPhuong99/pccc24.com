<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProductPolicyProductModel;

class ProductPolicyProductController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $product_id = $this->request->getVar('product_id');
        $productPolicyProductModel = new ProductPolicyProductModel();
        $product_policy_products     = $productPolicyProductModel->where('product_id', $product_id)->findAll();
        $data = [
            'product_policy_products' => $product_policy_products,
        ];

        return $this->respond($data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'product_id'  => 'required',
            'product_policy_id' => 'required'
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'product_id' => $this->request->getVar('product_id'),
            'product_policy_id' => $this->request->getVar('product_policy_id'),
        ];

        // The validation was successful.
        $productPolicyProductModel = new ProductPolicyProductModel();
        // Get the validated data.
        $productPolicyProduct = $productPolicyProductModel->where($data)->first();
        if ($productPolicyProduct) {
            $productPolicyProductModel->delete($productPolicyProduct->id);
            return $this->respond(['message' => "Thành công"]);
        } else {
            $productPolicyProductModel->insert($data);
            $id = $productPolicyProductModel->getInsertID();
            $data['id'] = $id;
            return $this->respond(['product_policy_product' => $data]);
        }
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $productPolicyProductModel = new ProductPolicyProductModel();
        $productPolicyProductModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
