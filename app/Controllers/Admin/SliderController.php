<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\SliderModel;
use App\Libraries\Upload;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\BaseBuilder;

class SliderController extends AdminBaseController
{
    use ResponseTrait;
    public function index()
    {
        $sliderModel      = new SliderModel();
        $sliders = $sliderModel->orderBy('created_at', 'DESC')
            ->paginate(20);
        $data = [
            'sliders' => $sliders,
            'pager' => $sliderModel->pager,
        ];
        return view('admin/sliders/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        return view('admin/sliders/new');
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'image' => [
                'uploaded[image]',
                'mime_in[image,image/jpg,image/jpeg,image/gif,image/png,image/webp]',
                'max_size[image,4096]',
            ],
        ];

        $name           = $this->request->getVar('name');

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $data = [
            'name'          => $name,
            'url'           => $this->request->getVar('url'),
            'position'      => $this->request->getVar('position'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $sliderModel = new SliderModel();
        // Get the validated data.
        $sliderModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/sliders')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $sliderModel   = new SliderModel();
        $slider        = $sliderModel->find($id);
        if (! $slider) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'slider'      => $slider,
        ];
        return view('admin/sliders/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {

        $data = [
            'id'            => $id,
            'name'          => $this->request->getVar('name'),
            'position'      => $this->request->getVar('position'),
            'url'           => $this->request->getVar('url'),
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $sliderModel = new SliderModel();
        // Get the validated data.
        $sliderModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $sliderModel = new SliderModel();
        $slider = $sliderModel->find($id);
        if (isset($slider->image_url)) {
            Upload::destroyPhoto($slider->image_url);
        }
        $sliderModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
