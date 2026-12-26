<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\PhotoModel;
use App\Libraries\Upload;
use CodeIgniter\API\ResponseTrait;

class PhotoController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $photoModel = new PhotoModel();
        $query = $this->request->getVar('q') ?? null;

        $photoModel = $photoModel->orderBy('created_at', 'DESC');
        if ($query) {
            $photoModel = $photoModel->like('name', $query);
        }
        $photos = $photoModel->paginate(20);

        $data = [
            'query' => $query,
            'photos' => $photos,
            'pager' => $photoModel->pager,
        ];
        return view('admin/photos/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        return view('admin/photos/new');
    }

    /**
     * Create
     */
    public function create()
    {
        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            return $this->respond(['data' => $image_url, 'message' => "Thêm thành công"]);
        }

        return $this->respond(['error' => "Không thể upload hình ảnh"], 400);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $photoModel = new PhotoModel();
        $photo = $photoModel->find($id);
        if (isset($photo->image_url)) {
            Upload::destroyPhoto($photo->image_url);
        }
        $photoModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
