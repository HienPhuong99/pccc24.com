<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProductPolicyModel;
use App\Libraries\Upload;

class ProductPolicyController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $productPolicyModel = new ProductPolicyModel();
        $product_policies     = $productPolicyModel->orderBy('id', 'DESC')->findAll();
        $data = [
            'product_policies' => $product_policies,
        ];
        if ($this->request->isAJAX()) {
            return $this->respond($data);
        } else
            return view('admin/product_policies/index', $data);
    }


    /**
     * New
     */
    public function new()
    {
        $data = [];
        return view('admin/product_policies/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'content'  => 'required',
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'content'       => $this->request->getVar('content'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $productPolicyModel = new ProductPolicyModel();
        // Get the validated data.
        $productPolicyModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/product-policies')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $productPolicyModel   = new ProductPolicyModel();
        $product_policy       = $productPolicyModel->find($id);
        if (! $product_policy) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'product_policy'   => $product_policy
        ];
        return view('admin/product_policies/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'content'   => 'required'
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'            => $id,
            'content'       => $this->request->getVar('content'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }

        // The validation was successful.
        $productPolicyModel = new ProductPolicyModel();
        // Get the validated data.
        $productPolicyModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $productPolicyModel = new ProductPolicyModel();
        $productPolicy = $productPolicyModel->find($id);
        if (isset($productPolicy->image_url)) {
            Upload::destroyPhoto($productPolicy->image_url);
        }
        $productPolicyModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
