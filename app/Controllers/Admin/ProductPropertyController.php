<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProductPropertyModel;

class ProductPropertyController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $product_id = $this->request->getVar('product_id');
        $productPropertyModel = new ProductPropertyModel();
        $product_properties     = $productPropertyModel->where('product_id', $product_id)->findAll();
        $data = [
            'product_properties' => $product_properties,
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
            'name' => 'required',
            'content' => 'required',
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'product_id' => $this->request->getVar('product_id'),
            'name' => $this->request->getVar('name'),
            'content' => $this->request->getVar('content'),
        ];

        // The validation was successful.
        $productPropertyModel = new ProductPropertyModel();
        $productPropertyModel->insert($data);
        $id = $productPropertyModel->getInsertID();
        $data['id'] = $id;
        return $this->respond(['product_property' => $data]);
    }
    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'product_id'  => 'required',
            'name' => 'required',
            'content' => 'required',
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'        => $id,
            'product_id' => $this->request->getVar('product_id'),
            'name' => $this->request->getVar('name'),
            'content' => $this->request->getVar('content'),
        ];

        // The validation was successful.
        $productPropertyModel = new ProductPropertyModel();
        // Get the validated data.
        $productPropertyModel->save($data);
        return $this->respond(['product_property' => $data]);
    }
    /**
     * Delete
     */
    public function delete($id)
    {
        $productPropertyModel = new ProductPropertyModel();
        $productPropertyModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
