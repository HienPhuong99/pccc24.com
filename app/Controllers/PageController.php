<?php

namespace App\Controllers;

use App\Models\PageModel;
use App\Models\PageTypeModel;
use CodeIgniter\Database\BaseBuilder;

class PageController extends BaseController
{
    public function index(): string
    {
        $pageModel   = new PageModel();
        $pages = $pageModel->orderBy('id', 'DESC')->paginate(20);
        $data = [
            'pages'  => $pages,
            'pager'  => $pageModel->pager,
        ];

        return view('pages/index', $data);
    }

    public function category($slug): string
    {
        $pageTypeModel   = new PageTypeModel();
        $pageModel   = new PageModel();
        $pageType = $pageTypeModel->where('slug', $slug)->first();
        $pages = $pageModel->where('page_type_id', $pageType->id)
            ->where('slug NOT LIKE', 'tac-gia-%')
            ->orderBy('id', 'DESC')->paginate(20);
        $data = [
            'page_type' => $pageType,
            'pages'     => $pages,
            'pager'     => $pageModel->pager,
        ];

        return view('pages/category', $data);
    }

    public function show($slug)
    {
        $pageModel   = new PageModel();
        $pageTypeModel   = new PageTypeModel();
        $page = $pageModel->where('slug', $slug)->first();
        if ($page) {
            $pageType = $pageTypeModel->where('id', $page->page_type_id)->first();
            $pages    = $pageModel->where('page_type_id', $page->page_type_id)
                ->where('slug NOT LIKE', 'tac-gia-%')
                ->findAll();
            $data = [
                'page'  => $page,
                'pages' => $pages,
                'page_type' => $pageType,
            ];

            return view('pages/show', $data);
        } else {
            return view('pages/notfound');
        }
    }
}
