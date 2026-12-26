<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Libraries\Upload;
use App\Models\ArticleModel;

class ArticleController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $articleModel = new ArticleModel();
        $articles = $articleModel->orderBy('created_at', "DESC")->paginate(20);
        $data = [
            'articles' => $articles,
            'pager' => $articleModel->pager,
        ];
        return view('admin/articles/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $data = [];
        return view('admin/articles/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'title'  => 'required',
            'description' => 'required',
            'content'   => 'required',
            'canonical_url' => 'permit_empty|valid_url_strict',
            'meta_robots_index' => 'permit_empty|in_list[index,noindex]',
            'meta_robots_follow' => 'permit_empty|in_list[follow,nofollow]',
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'title'         => $this->request->getVar('title'),
            'slug'          => makeSlug($name),
            'canonical_url'      => $this->request->getVar('canonical_url') ?: null,
            'meta_robots_index'  => $this->request->getVar('meta_robots_index') ?: 'index',
            'meta_robots_follow' => $this->request->getVar('meta_robots_follow') ?: 'follow',
            //'article_type_id' => $this->request->getVar('article_type_id'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $articleModel = new ArticleModel();
        // Get the validated data.
        $articleModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/articles')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $articleModel   = new ArticleModel();
        $article        = $articleModel->find($id);
        if (! $article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'article'   => $article
        ];
        return view('admin/articles/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'name'  => 'required',
            'description' => 'required',
            'content'   => 'required',
            'canonical_url' => 'permit_empty|valid_url_strict',
            'meta_robots_index' => 'permit_empty|in_list[index,noindex]',
            'meta_robots_follow' => 'permit_empty|in_list[follow,nofollow]',
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'id'            => $id,
            'name'          => $name,
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'title'         => $this->request->getVar('title'),
            'slug'          => makeSlug($name),
            'popular'       => $this->request->getVar('popular') == 'on' ? 1 : 0,
            'canonical_url'      => $this->request->getVar('canonical_url') ?: null,
            'meta_robots_index'  => $this->request->getVar('meta_robots_index') ?: 'index',
            'meta_robots_follow' => $this->request->getVar('meta_robots_follow') ?: 'follow',
            //'article_type_id' => $this->request->getVar('article_type_id'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }

        // The validation was successful.
        $articleModel = new ArticleModel();
        // Get the validated data.
        $articleModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $articleModel = new ArticleModel();
        $article = $articleModel->find($id);
        if (isset($article->image_url)) {
            Upload::destroyPhoto($article->image_url);
        }
        $articleModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
