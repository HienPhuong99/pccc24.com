<?php

namespace App\Controllers;

use App\Models\SliderModel;
use App\Models\ArticleModel;
use CodeIgniter\Database\BaseBuilder;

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
        $article = $articleModel->where('slug', $slug)->where('id', $id)->first();
        if ($article) {
            $popularArticles = $articleModel->where('popular', 1)->findAll(5, 0);

            $data = [
                'article'  => $article,
                'popular_articles' => $popularArticles,
                'canonicalUrl' => !empty($article->canonical_url) ? $article->canonical_url : current_url(),
                'metaRobots'   => trim(($article->meta_robots_index ?: 'index') . ', ' . ($article->meta_robots_follow ?: 'follow')),
            ];

            return view('articles/show', $data);
        } else {
            return view('errors/notfound');
        }
    }
}
