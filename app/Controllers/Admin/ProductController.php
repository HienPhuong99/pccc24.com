<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Libraries\Upload;

class ProductController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $category_id  = $this->request->getVar('category_id') ?? null;
        $query        = $this->request->getVar('q') ?? null;
        $productModel = new ProductModel();
        $productModel = $productModel->select("products.*, categories.name as category_name")->join('categories', 'categories.id=products.category_id', 'left');
        if ($category_id) {
            $productModel = $productModel->where('category_id', $category_id);
        }
        if ($query) {
            $productModel = $productModel->like('products.name', $query);
        }

        $products     = $productModel->orderBy('created_at', 'DESC')->paginate(20);
        $data = [
            'query' => $query,
            'products' => $products,
            'pager' => $productModel->pager,
        ];

        return view('admin/products/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $data = [];
        return view('admin/products/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'title' => 'required',
            'parent_id' => 'required',
            'content'   => 'required'
        ];

        $name           = $this->request->getVar('name');
        $parent_id      = $this->request->getVar('parent_id');
        $children_id    = $this->request->getVar('category_children_id');
        $category_id    = $parent_id;

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        if ($children_id) {
            $category_id = $children_id;
        }

        $data = [
            'name'          => $name,
            'title'         => $this->request->getVar('title'),
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'category_id'   => intval($category_id),
            'slug'          => makeSlug($name),
            'price'         => (int) preg_replace('/\D/', '', (string) $this->request->getVar('price')),
            'supplier_id'   => $this->request->getVar('supplier_id'),
            'sorted'        => $this->request->getVar('sorted') ? intval($this->request->getVar('sorted')) : 999,
        
            ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $productModel = new ProductModel();
        // Get the validated data.
        $productModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/products')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $productModel   = new ProductModel();
        $product        = $productModel->find($id);
        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'product'   => $product
        ];
        return view('admin/products/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
            'parent_id' => 'required',
            'content'   => 'required'
        ];

        $name           = $this->request->getVar('name');
        $parent_id      = $this->request->getVar('parent_id');
        $children_id    = $this->request->getVar('category_children_id');
        $category_id    = $parent_id;

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        if ($children_id) {
            $category_id = $children_id;
        }

        $data = [
            'id'            => $id,
            'name'          => $name,
            'title'         => $this->request->getVar('title'),
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'category_id'   => intval($category_id),
            'slug'          => makeSlug($name),
            'price'         => (int) preg_replace('/\D/', '', (string) $this->request->getVar('price')),
            'popular'       => $this->request->getVar('popular') == 'on' ? 1 : 0,
            'supplier_id'   => $this->request->getVar('supplier_id'),
            'sorted'        => $this->request->getVar('sorted') ? intval($this->request->getVar('sorted')) : 999,
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }

        // The validation was successful.
        $productModel = new ProductModel();
        // Get the validated data.
        $productModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (isset($product->image_url)) {
            Upload::destroyPhoto($product->image_url);
        }
        $productModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
