<?php

namespace App\Controllers;

use App\Models\SliderModel;
use App\Models\PolicyModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ArticleModel;
use CodeIgniter\Database\BaseBuilder;

class HomeController extends BaseController
{
    public function index(): string
    {
        $sliderModel = new SliderModel();
        $sliders = $sliderModel->findAll();
        $policyModel = new PolicyModel();
        $policies = $policyModel->where('position', 1)->orderBy('sorted', 'ASC')->findAll();
        $sliders2 = $policyModel->where('position', 2)->orderBy('sorted', 'ASC')->findAll(6, 0);

        $categoryModel = new CategoryModel();
        $categories = $categoryModel->where('popular', true)->orderBy('home_sorted', 'ASC')->findAll();

        $category_ids = [];
        $sql = [];
        $cts = [];
        foreach ($categories as $ct) {
            $category_ids[] = $ct->id;
            // $sql[] = "
        	// 	(SELECT id, name, image_url, price, slug, category_id
        	// 	FROM products where category_id={$ct->id} order by id desc limit 5)";
        
        $sql[] = "
        (SELECT id, name, image_url, price, slug, category_id
        FROM products 
        WHERE category_id={$ct->id} 
        ORDER BY sorted ASC, id DESC
        LIMIT 5)";
        }
        if(count($sql) > 0){
            $sql_string = implode(' UNION ALL ', $sql);
            $db = db_connect();
            $query = $db->query($sql_string);
        }
        
        foreach ($categories as $ct2) {
            $pr = [];
            foreach ($query->getResult() as $row) {
                if ($ct2->id == $row->category_id) {
                    $pr[] = $row;
                }
            }
            if (count($pr) > 0) {
                $ct2->products = $pr;
                $cts[] = $ct2;
            }
        }

        // tin tức
        $articleModel = new ArticleModel();
        $articles = $articleModel->orderBy('id', 'DESC')->findAll(4, 0);

        $data = [
            'sliders'   => $sliders,
            'policies'  => $policies,
            'sliders2'  => $sliders2,
            'categoriesHome' => $cts,
            'articles' => $articles
        ];

        return view('home/index', $data);
    }

    public function contact(): string
    {
        return view('contacts/index');
    }
}
