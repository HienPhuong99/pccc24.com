<?php

namespace App\Controllers;

use App\Entities\ProductProperty;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\SettingModel;
use App\Models\ProductPolicyModel;
use App\Models\ProductPropertyModel;
use CodeIgniter\Database\BaseBuilder;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel    = new ProductModel();
        $products = $productModel->paginate(20);
        $data = [
            'products' => $products,
            'pager' => $productModel->pager
        ];

        return view('products/index', $data);
    }

    public function show($slug, $id)
    {
        $productModel   = new ProductModel();
        $product = $productModel->where('slug', $slug)->where('id', $id)->first();
        if ($product) {

            $products = $productModel->where('category_id', $product->category_id)->findAll(4, 0);
            $categoryModel = new CategoryModel();
            $propertyModel = new ProductPropertyModel();
            $category = $categoryModel->find($product->category_id);
            $category->parent = null;
            if ($category->parent_id) {
                $category->parent = $categoryModel->find($category->parent_id);
            }
            $productPolicyModel = new ProductPolicyModel();
            $product_policies = $productPolicyModel->select("*")
                ->join('product_policy_products', 'product_policy_products.product_policy_id=product_policies.id')
                ->where('product_policy_products.product_id', $product->id)
                ->findAll();
            $productPopulars = $productModel->where('popular', 1)->findAll(5, 0);
            $properties = $propertyModel->where('product_id', $product->id)->findAll();
            $data = [
                'product'  => $product,
                'category' => $category,
                'products' => $products,
                'properties' => $properties,
                'products_popular' => $productPopulars,
                'product_policies' => $product_policies,

            ];

            return view('products/show', $data);
        } else {
            $this->response->setStatusCode(404);
            return view('errors/notfound');
        }
    }

    /**
     * Tìm kiếm
     */
    public function search()
    {
        $productModel   = new ProductModel();
        $query          = $this->request->getVar('q');
        $products       = $productModel->like('name', $query)->paginate(20);
        $productPopulars = $productModel->where('popular', 1)->findAll(5, 0);

        $data = [
            'products' => $products,
            'products_popular' => $productPopulars,
            'query' => $query,
            'pager' => $productModel->pager

        ];

        return view('products/search', $data);
    }
}
