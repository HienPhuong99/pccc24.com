<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{

    public function show($slug)
    {
        $categoryModel  = new CategoryModel();
        $sorted         = $this->request->getGet('sorted');
        $sorted         = is_string($sorted) && ctype_digit($sorted) ? (int) $sorted : '';
        $category       = $categoryModel->where('slug', $slug)->first();
        if ($category) {
            if ($category->slug !== $slug) {
                return $this->moved(url_to('categories.show', $category->slug));
            }
            $productModel    = new ProductModel();
            $productModelPopular = new ProductModel();

            $productModel = $productModel
                ->where('category_id', $category->id)
                ->orWhereIn('category_id', function ($query) use ($category) {
                    $query->select('id')
                        ->from('categories')
                        ->where('parent_id', $category->id);
                });

            if ($sorted == 1) {
                $productModel = $productModel->orderBy('name', 'ASC');
            } elseif ($sorted == 2) {
                $productModel = $productModel->orderBy('name', 'DESC');
            } elseif ($sorted == 3) {
                $productModel = $productModel->orderBy('price', 'ASC');
            } elseif ($sorted == 4) {
                $productModel = $productModel->orderBy('price', 'DESC');
            } else {
                // $productModel = $productModel->orderBy('created_at', 'DESC');
            $productModel = $productModel->orderBy('sorted', 'ASC')->orderBy('created_at', 'DESC');
                }
            $products = $productModel->paginate(20);
            $productPopulars = $productModelPopular->where('popular', 1)->findAll(5, 0);
            $data = [
                'category'  => $category,
                'parent'    => $category->parent_id ? $categoryModel->find($category->parent_id) : null,
                'products' => $products,
                'products_popular' => $productPopulars,
                'sorted' => $sorted,
                'pager' => $productModel->pager
            ];

            return view('categories/show', $data);
        } else {
            throw PageNotFoundException::forPageNotFound();
        }
    }
}
