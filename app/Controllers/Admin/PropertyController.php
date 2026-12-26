<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\PropertyModel;

class PropertyController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $category_id = $this->request->getVar('category_id');
        $propertyModel = new PropertyModel();
        $properties    = $propertyModel->where('category_id', $category_id)->findAll();

        $result = [];
        foreach ($properties as $p) {

            if (empty($p->parent_id)) {
                $childrens = [];
                foreach ($properties as $c) {
                    if ($p->id == $c->parent_id) {
                        $childrens[] = $c;
                    }
                }
                $p->childrens = $childrens;
                $result[] = $p;
            }
        }
        $data = [
            'properties' => $result,
        ];
        return $this->respond($data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'category_id'  => 'required',
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'       => $this->request->getVar('name'),
            'parent_id'  => $this->request->getVar('parent_id') ?? null,
            'category_id'  => $this->request->getVar('category_id'),
            'sorted'     => $this->request->getVar('sorted') ?? 1,
        ];

        // The validation was successful.
        $propertyModel = new PropertyModel();
        // Get the validated data.
        $propertyModel->insert($data);
        $id = $propertyModel->getInsertID();
        $data['id'] = $id;
        return $this->respond($data);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $propertyModel   = new PropertyModel();
        $property        = $propertyModel->find($id);
        if (! $property) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'property'   => $property
        ];
        return $this->respond($data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $data = [
            'id'            => $id,
            'name'          => $this->request->getVar('name'),
            'parent_id'     => $this->request->getVar('parent_id') ?? null,
            'sorted'        => $this->request->getVar('sorted') ?? 1,
        ];

        // The validation was successful.
        $propertyModel = new PropertyModel();
        // Get the validated data.
        $propertyModel->save($data);
        return $this->respond($data);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $propertyModel = new PropertyModel();
        $propertyModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
