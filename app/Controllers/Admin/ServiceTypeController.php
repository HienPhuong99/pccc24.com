<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ServiceTypeModel;

class ServiceTypeController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $serviceModel = new ServiceTypeModel();
        $service_types = $serviceModel->orderBy('id', "DESC")->findAll();
        $data = [
            'service_types' => $service_types,
        ];
        return view('admin/service_types/index', $data);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $serviceModel = new ServiceTypeModel();
        $serviceType   = $serviceModel->find($id);
        if (! $serviceType) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'service_type' => $serviceType,
        ];
        return view('admin/service_types/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
        ];

        $name = $this->request->getVar('name');
        $data = [
            'id'            => $id,
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'enabled'       => $this->request->getVar('enabled'),
            'slug'          => makeSlug($name),
            'sorted'        => (int)$this->request->getVar('sorted'),
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }


        // The validation was successful.
        $serviceModel = new ServiceTypeModel();
        // Get the validated data.
        $serviceModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }
}
