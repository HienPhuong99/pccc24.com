<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductPolicyModel;
use App\Models\ProductPropertyModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel    = new ProductModel();
        $products = $productModel->orderBy('sorted', 'ASC')->orderBy('id', 'DESC')->paginate(20);
        $data = [
            'products' => $products,
            'pager' => $productModel->pager,
            'products_popular' => (new ProductModel())->where('popular', 1)->findAll(5, 0),
        ];

        return view('products/index', $data);
    }

    public function show($slug, $id)
    {
        $productModel   = new ProductModel();
        $product = $productModel->find($id);
        if ($product) {
            // Đổi tên sản phẩm làm đổi slug: chuyển URL cũ về URL mới
            if ($product->slug !== $slug) {
                return $this->moved(url_to('products.show', $product->slug, $product->id));
            }

            $products = $productModel->where('category_id', $product->category_id)->findAll(4, 0);
            $categoryModel = new CategoryModel();
            $propertyModel = new ProductPropertyModel();
            $category = $categoryModel->find($product->category_id);
            if (! $category) {
                throw PageNotFoundException::forPageNotFound();
            }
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
            throw PageNotFoundException::forPageNotFound();
        }
    }

    /**
     * Tìm kiếm
     */
    public function search()
    {
        $productModel   = new ProductModel();
        $query          = $this->request->getGet('q');
        $query          = is_string($query) ? trim($query) : '';
        // Tìm theo từng từ: "bình co2" ra cả "Bình chữa cháy khí CO2"
        foreach (preg_split('/\s+/u', $query, 10, PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
            $productModel->like('name', $word);
        }
        $products       = $productModel->paginate(20);
        $productPopulars = $productModel->where('popular', 1)->findAll(5, 0);

        $data = [
            'products' => $products,
            'products_popular' => $productPopulars,
            'query' => $query,
            'pager' => $productModel->pager,
            'metaRobots' => 'noindex, follow',
        ];

        return view('products/search', $data);
    }
}
