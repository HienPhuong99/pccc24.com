<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;

use CodeIgniter\API\ResponseTrait;
use App\Models\SettingModel;

class SettingController extends AdminBaseController
{
    use ResponseTrait;

    public function index()
    {
        $settingModel = new SettingModel();
        $settings = $settingModel->findAll();

        $data = [
            'settings' => $settings
        ];
        return view('admin/settings/index', $data);
    }

    /**
     * New
     */
    public function new()
    {
        return view('admin/settings/new');
    }

    /**
     * Create
     */
    public function create()
    {
        $fields = [
            'setting_key'  => 'required',
            'setting_value'  => 'required',
            'setting_label'  => 'required',
        ];


        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        $settingKey = $this->request->getVar('setting_key');
        $settingValue = $this->request->getVar('setting_value');

        $data = [
            'setting_key'       => $settingKey,
            'setting_value'     => $settingValue,
            'is_html'           => $this->request->getVar('is_html') == 'on' ? 1 : 0,
            'setting_label'     => $this->request->getVar('setting_label'),
            'image_url'         => $this->request->getVar('image_url'),
        ];


        // The validation was successful.
        $settingModel = new SettingModel();
        // Get the validated data.
        $settingModel->insert($data);
        $cache = \Config\Services::cache();
        $cache->save($settingKey, $settingValue);
        return $this->respond(['redirect' => url_to('admin/settings')]);
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $settingModel   = new SettingModel();
        $setting        = $settingModel->find($id);
        $data = [
            'setting'   => $setting
        ];
        return view('admin/settings/edit', $data);
    }

    /**
     * Update
     */
    public function update($id)
    {
        $fields = [
            'setting_label'  => 'required',
            'setting_value'  => 'required',
        ];

        if (!$this->validate($fields)) {
            // The validation failed.
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }
        $settingKey = $this->request->getVar('setting_key');
        $settingValue = $this->request->getVar('setting_value');

        $data = [
            'id'            => $id,
            'setting_label' => $this->request->getVar('setting_label'),
            'setting_value' => $settingValue,
            'image_url'     => $this->request->getVar('image_url'),
        ];

        // The validation was successful.
        $settingModel = new SettingModel();
        // Get the validated data.
        $settingModel->save($data);
        $cache = \Config\Services::cache();
        $cache->save($settingKey, $settingValue);
        return $this->respond(['message' => "Thành công"]);
    }

    /**
     * Delete
     */
    public function delete($id)
    {
        $settingModel = new SettingModel();
        $settingModel->delete($id);
        return $this->respond(['id' => $id]);
    }
}
