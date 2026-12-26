<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Libraries\Upload;
use App\Models\PolicyModel;

class PolicyController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $policyModel = new PolicyModel();
        $policies = $policyModel->orderBy('created_at', "DESC")->paginate(20);
        $data = [
            'policies' => $policies,
            'pager' => $policyModel->pager,
        ];
        return view('admin/policies/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $data = [];
        return view('admin/policies/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'description' => 'required',
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'url'           => $this->request->getVar('url'),
            'sorted'        => $this->request->getVar('sorted'),
            'position'      => $this->request->getVar('position'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $policyModel = new PolicyModel();
        // Get the validated data.
        $policyModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/policies')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $policyModel   = new PolicyModel();
        $policy        = $policyModel->find($id);
        if (! $policy) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'policy'   => $policy
        ];
        return view('admin/policies/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
            'description' => 'required'
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'            => $id,
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'sorted'        => $this->request->getVar('sorted'),
            'position'      => $this->request->getVar('position'),
            'url'           => $this->request->getVar('url'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }

        // The validation was successful.
        $policyModel = new PolicyModel();
        // Get the validated data.
        $policyModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $policyModel = new PolicyModel();
        $policy = $policyModel->find($id);
        if (isset($policy->image_url)) {
            Upload::destroyPhoto($policy->image_url);
        }
        $policyModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
