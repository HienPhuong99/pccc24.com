<?php

namespace App\Controllers;

use App\Models\PageModel;
use App\Models\PageTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class PageController extends BaseController
{
    public function category($slug)
    {
        $pageTypeModel   = new PageTypeModel();
        $pageModel   = new PageModel();
        $pageType = $pageTypeModel->where('slug', $slug)->first();
        if (! $pageType) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($pageType->slug !== $slug) {
            return $this->moved(url_to('pages.category', $pageType->slug));
        }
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

    public function show($slug, ...$extra)
    {
        $pageModel   = new PageModel();
        $pageTypeModel   = new PageTypeModel();
        $page = $pageModel->where('slug', $slug)->first();
        if ($page) {
            // $extra: địa chỉ cũ có phần thừa phía sau
            if ($page->slug !== $slug || $extra !== []) {
                return $this->moved(url_to('pages.show', $page->slug));
            }
            $pageType = $pageTypeModel->where('id', $page->page_type_id)->first();
            if (! $pageType) {
                throw PageNotFoundException::forPageNotFound();
            }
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
            throw PageNotFoundException::forPageNotFound();
        }
    }
}
