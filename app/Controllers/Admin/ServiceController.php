<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Libraries\Upload;
use App\Models\ServiceModel;
use App\Models\ServiceTypeModel;

class ServiceController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $serviceModel = new ServiceModel();
        // $services = $serviceModel->orderBy('created_at', "DESC")->paginate(20);
        // $services = $serviceModel->orderBy('sorted', 'ASC')->orderBy('created_at', "DESC")->paginate(20); //Sửa
        
        $services = $serviceModel->orderBy('sorted = 0', 'ASC', false) // Ép số 0 rớt xuống cuối
                                ->orderBy('sorted', 'ASC')            // Xếp 1, 2, 3...
                                ->orderBy('id', 'DESC')               // Cuối cùng xếp bài mới nhất
                                ->paginate(20);

        $data = [
            'services' => $services,
            'pager' => $serviceModel->pager,



        ];
        return view('admin/services/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        $serviceTypeModel = new ServiceTypeModel();
        $service_types = $serviceTypeModel->where('enabled', 1)->findAll();
        $data = [
            'service_types' => $service_types
        ];
        return view('admin/services/new', $data);
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'name'  => 'required',
            'title' => 'required',
            'description' => 'required',
            'content'   => 'required',
            'service_type_id' => 'required',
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
            'title'         => $this->request->getVar('title'),
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'slug'          => makeSlug($name),
            'service_type_id' => $this->request->getVar('service_type_id'),
            'sorted'        => (int) $this->request->getVar('sorted'),
            'canonical_url'      => $this->request->getVar('canonical_url') ?: null,
            'meta_robots_index'  => $this->request->getVar('meta_robots_index') ?: 'index',
            'meta_robots_follow' => $this->request->getVar('meta_robots_follow') ?: 'follow',
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }
        // The validation was successful.
        $serviceModel = new ServiceModel();
        // Get the validated data.
        $serviceModel->insert($data);
        return $this->respond(['redirect' => url_to('admin/services')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $serviceModel   = new ServiceModel();
        $service        = $serviceModel->find($id);
        if (! $service) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $serviceTypeModel = new ServiceTypeModel();
        $service_types = $serviceTypeModel->where('enabled', 1)->findAll();
        $data = [
            'service_types' => $service_types,
            'service'   => $service
        ];
        return view('admin/services/edit', $data);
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
            'service_type_id' => 'required',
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
            'title'         => $this->request->getVar('title'),
            'description'   => $this->request->getVar('description'),
            'content'       => $this->request->getVar('content'),
            'slug'          => makeSlug($name),
            'service_type_id' => $this->request->getVar('service_type_id'),
            'sorted'        => (int) $this->request->getVar('sorted'),
            'canonical_url'      => $this->request->getVar('canonical_url') ?: null,
            'meta_robots_index'  => $this->request->getVar('meta_robots_index') ?: 'index',
            'meta_robots_follow' => $this->request->getVar('meta_robots_follow') ?: 'follow',
        ];

        $file = $this->request->getFile('image');

        $image_url = Upload::upload($file);
        if ($image_url) {
            $data['image_url'] = $image_url;
        }

        // The validation was successful.
        $serviceModel = new ServiceModel();
        // Get the validated data.
        $serviceModel->save($data);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $serviceModel = new ServiceModel();
        $service = $serviceModel->find($id);
        if (isset($service->image_url)) {
            Upload::destroyPhoto($service->image_url);
        }
        $serviceModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
