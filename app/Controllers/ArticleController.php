<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleController extends BaseController
{
    public function index(): string
    {
        $articleModel   = new ArticleModel();
        $articles = $articleModel->orderBy('id', 'DESC')->paginate(20);
        $popularArticles = $articleModel->where('popular', 1)->findAll(5, 0);
        $data = [
            'articles'  => $articles,
            'pager'     => $articleModel->pager,
            'popular_articles' => $popularArticles
        ];

        return view('articles/index', $data);
    }


    public function show($slug, $id)
    {
        $articleModel   = new ArticleModel();
        $article = $articleModel->find($id);
        if (! $article) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Đổi tên bài làm đổi slug: chuyển URL cũ về URL mới
        if ($article->slug !== $slug) {
            return redirect()->to(url_to('articles.show', $article->slug, $article->id), 301);
        }

        $data = [
            'article'          => $article,
            'popular_articles' => $articleModel->where('popular', 1)->findAll(5, 0),
            'canonicalUrl'     => !empty($article->canonical_url) ? $article->canonical_url : current_url(),
            'metaRobots'       => trim(($article->meta_robots_index ?: 'index') . ', ' . ($article->meta_robots_follow ?: 'follow')),
        ];

        return view('articles/show', $data);
    }
}
