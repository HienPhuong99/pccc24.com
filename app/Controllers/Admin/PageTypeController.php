<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\PageModel;
use App\Models\PageTypeModel;
use CodeIgniter\API\ResponseTrait;

class PageTypeController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $pageTypeModel = new PageTypeModel();

        $data = [
            'page_types' => $pageTypeModel->findAll(),
        ];
        return view('admin/page_types/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $data = [];
        return view('admin/page_types/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'position' => 'required',
            'category' => 'required'
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'          => $name,
            'position'      => $this->request->getVar('position'),
            'category'      => $this->request->getVar('category'),
            'description'   => $this->request->getVar('description'),
            'slug'          => makeSlug($name),
        ];


        // The validation was successful.
        $pageTypeModel = new PageTypeModel();
        // Get the validated data.
        $pageTypeModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/page-types')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $pageTypeModel   = new PageTypeModel();
        $pageType        = $pageTypeModel->find($id);
        if (! $pageType) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'page_type'   => $pageType
        ];
        return view('admin/page_types/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
            'position' => 'required',
            'category' => 'required'
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'            => $id,
            'name'          => $name,
            'sorted'        => $this->request->getVar('sorted'),
            'position'      => $this->request->getVar('position'),
            'category'      => $this->request->getVar('category'),
            'description'   => $this->request->getVar('description'),
            'popular'       => $this->request->getVar('popular') == 'on' ? 1 : 0,
            'slug'          => makeSlug($name),
        ];

        // The validation was successful.
        $pageTypeModel = new PageTypeModel();
        // Get the validated data.
        $pageTypeModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        if ((new PageModel())->where('page_type_id', $id)->countAllResults() > 0) {
            return $this->respond(['message' => 'Danh mục còn trang con. Hãy chuyển hoặc xóa các trang đó trước.'], 409);
        }
        $pageTypeModel = new PageTypeModel();
        $pageTypeModel->delete($id);

        return $this->respond(['id' => $id]);
    }
}
