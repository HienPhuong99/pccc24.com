<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Libraries\Upload;

class CategoryController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $categoryModel = new CategoryModel();
        $parent_id  = $this->request->getVar('parent_id') ?? null;
        $categories = $categoryModel->where('parent_id', $parent_id)->orderBy('sorted', 'ASC')->findAll();
        $data = [
            'categories' => $categories
        ];
        return view('admin/categories/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->where('parent_id', null)->orderBy('sorted', 'ASC')->findAll();
        $data = [
            'categories' => $categories
        ];
        return view('admin/categories/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
        ];

        $name       = $this->request->getVar('name');
        $parent_id  = $this->request->getVar('parent_id');
        $data = [
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'), // Thêm dòng này cho chức năng tạo nội dung ở nhóm mặt hàng
            'sorted'        => $this->request->getVar('sorted') ? intval($this->request->getVar('sorted')) : 999,
            'home_sorted' => $this->request->getVar('home_sorted') ? intval($this->request->getVar('home_sorted')) : 999,
            'parent_id'     => intval($parent_id) > 0 ? $parent_id : null,
            'slug'          => makeSlug($name)

        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $categoryModel = new CategoryModel();
        // Get the validated data.
        $categoryModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/categories')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->where('parent_id', null)->orderBy('sorted', 'ASC')->findAll();
        $category   = $categoryModel->find($id);
        if (! $category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $hasChildren = $categoryModel->where('parent_id', $id)->countAllResults();
        $data = [
            'categories' => $categories,
            'category'   => $category,
            'has_children' => $hasChildren,
        ];
        return view('admin/categories/edit', $data);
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
        $parent_id = $this->request->getVar('parent_id');
        $data = [
            'id'            => $id,
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'), // Thêm dòng này cho chức năng tạo nội dung ở nhóm mặt hàng
            'sorted'        => $this->request->getVar('sorted') ? intval($this->request->getVar('sorted')) : 999,
            'home_sorted' => $this->request->getVar('home_sorted') ? intval($this->request->getVar('home_sorted')) : 999,
            'popular'       => $this->request->getVar('popular') == 'on' ? 1 : 0,
            'parent_id'     => intval($parent_id) > 0 && (int) $parent_id !== (int) $id ? $parent_id : null,
            'slug'          => makeSlug($name)
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $file = $this->request->getFile('image');
        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $categoryModel = new CategoryModel();
        // Get the validated data.
        $categoryModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $categoryModel = new CategoryModel();
        $category = $categoryModel->find($id);

        // Xóa danh mục sẽ xóa cả danh mục con, nên chỉ cho xóa khi không còn sản phẩm nào
        $ids   = array_column($categoryModel->select('id')->where('parent_id', $id)->asArray()->findAll(), 'id');
        $ids[] = $id;
        if ((new ProductModel())->whereIn('category_id', $ids)->countAllResults() > 0) {
            return $this->respond(['message' => 'Danh mục còn sản phẩm. Hãy chuyển sản phẩm sang danh mục khác trước khi xóa.'], 409);
        }

        if (isset($category->image_url)) {
            Upload::destroyPhoto($category->image_url);
        }
        $categoryModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
