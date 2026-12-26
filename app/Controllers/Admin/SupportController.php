<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Libraries\Upload;
use App\Models\SupportModel;

class SupportController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $supportModel = new SupportModel();
        $supports = $supportModel->orderBy('id', "DESC")->findAll();
        $data = [
            'supports' => $supports,
        ];
        return view('admin/supports/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $data = [];
        return view('admin/supports/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'content'   => 'required'
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'          => $name,
            'content'       => $this->request->getVar('content'),
            'support_type'  => $this->request->getVar('support_type'),
            'sorted'        => $this->request->getVar('sorted'),
        ];

        // $file = $this->request->getFile('image');

        // $image_url = Upload::upload($file);
        // if ($image_url) {
        //     $data['image_url'] = $image_url;
        // }
        // The validation was successful.
        $supportModel = new SupportModel();
        // Get the validated data.
        $supportModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/supports')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $supportModel   = new SupportModel();
        $support        = $supportModel->find($id);
        if (! $support) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'support'   => $support
        ];
        return view('admin/supports/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
            'content'   => 'required'
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'            => $id,
            'name'          => $name,
            'support_type'  => $this->request->getVar('support_type'),
            'content'       => $this->request->getVar('content'),
            'sorted'        => $this->request->getVar('sorted'),
        ];

        // $file = $this->request->getFile('image');

        // $image_url = Upload::upload($file);
        // if ($image_url) {
        //     $data['image_url'] = $image_url;
        // }

        // The validation was successful.
        $supportModel = new SupportModel();
        // Get the validated data.
        $supportModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $supportModel = new SupportModel();
        $support = $supportModel->find($id);
        if (isset($support->image_url)) {
            Upload::destroyPhoto($support->image_url);
        }
        $supportModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}