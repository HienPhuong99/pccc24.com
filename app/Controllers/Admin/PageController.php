<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\PageModel;
use App\Libraries\Upload;
use App\Models\PageTypeModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\BaseBuilder;

class PageController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $pageModel      = new PageModel();
        $page_type_id   = $this->request->getVar('page_type_id') ?? null;
        $query          = $this->request->getVar('q') ?? null;
        $category       = $this->request->getVar('category') ?? null;
        $pageModel = $pageModel->select("pages.*, page_types.name as category_name")
            ->join('page_types', 'page_types.id=pages.page_type_id', 'left');

        if ($page_type_id) {
            $pageModel = $pageModel->where('page_type_id', $page_type_id);
        }

        if ($category) {
            $pageModel = $pageModel->whereIn('page_type_id', static function (BaseBuilder $builder) use ($category) {
                $builder->select('id')->from('page_types')->where('category', $category);
            });
        }
        if ($query) {
            $pageModel = $pageModel->like('pages.name', $query);
        }

        $pages = $pageModel->orderBy('created_at', 'DESC')
            ->paginate(20);
        $data = [
            'query' => $query,
            'category' => $category,
            'pages' => $pages,
            'pager' => $pageModel->pager,
        ];
        return view('admin/pages/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $pageTypeModel = new PageTypeModel();
        $data = [
            'page_types' => $pageTypeModel->findAll()
        ];
        return view('admin/pages/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'title' => 'required',
            'page_type_id' => 'required',
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'          => $name,
            'title'         => $this->request->getVar('title'),
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'page_type_id'  => $this->request->getVar('page_type_id'),
            'slug'          => makeSlug($name),
            'url'           => empty($this->request->getVar('url')) ? null : $this->request->getVar('url'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $pageModel = new PageModel();
        // Get the validated data.
        $pageModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/pages')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $pageModel   = new PageModel();
        $pageTypeModel   = new PageTypeModel();
        $page        = $pageModel->find($id);
        if (! $page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'page'      => $page,
            'page_types' => $pageTypeModel->findAll()
        ];
        return view('admin/pages/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
            'page_type_id' => 'required'
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'            => $id,
            'name'          => $name,
            'title'         => $this->request->getVar('title'),
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'page_type_id'  => $this->request->getVar('page_type_id'),
            'slug'          => makeSlug($name),
            'url'           => empty($this->request->getVar('url')) ? null : $this->request->getVar('url'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $pageModel = new PageModel();
        // Get the validated data.
        $pageModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $pageModel = new PageModel();
        $page = $pageModel->find($id);
        if (isset($page->image_url)) {
            Upload::destroyPhoto($page->image_url);
        }
        $pageModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
