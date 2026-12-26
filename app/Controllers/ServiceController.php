<?php

namespace App\Controllers;

use App\Models\ServiceTypeModel;
use App\Models\ServiceModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Exceptions\PageNotFoundException;

class ServiceController extends BaseController
{
    public function index(): string
    {
        $serviceModel   = new ServiceModel();
        // $services = $serviceModel->orderBy('id', 'DESC')->paginate(20);

        // $services = $serviceModel->orderBy('sorted', 'ASC')->orderBy('id', 'DESC')->paginate(20);

        $services = $serviceModel->orderBy('sorted = 0', 'ASC', false) // Ép số 0 rớt xuống cuối
                                 ->orderBy('sorted', 'ASC')            // Xếp 1, 2, 3...
                                 ->orderBy('id', 'DESC')               // Cuối cùng xếp bài mới nhất
                                 ->paginate(20);

        $data = [
            'services'  => $services,
            'pager'     => $serviceModel->pager,
        ];

        return view('services/index', $data);
    }

    public function category($slug)
    {
        $serviceTypeModel = new ServiceTypeModel();
        $serviceType    = $serviceTypeModel->where('slug', $slug)->first();
        $serviceModel   = new ServiceModel();
        if ($serviceType) {
            if ($serviceType->slug !== $slug) {
                return $this->moved(url_to('services.category', $serviceType->slug));
            }
            // $services = $serviceModel->where('service_type_id', $serviceType->id)
            //     ->orderBy('id', 'DESC')
            //     ->paginate(20);

            // $services = $serviceModel->where('service_type_id', $serviceType->id)
            //     ->orderBy('sorted', 'ASC')  // <-- THÊM DÒNG NÀY
            //     ->orderBy('id', 'DESC')
            //     ->paginate(20);

            $services = $serviceModel->where('service_type_id', $serviceType->id)
                ->orderBy('sorted = 0', 'ASC', false)
                ->orderBy('sorted', 'ASC')
                ->orderBy('id', 'DESC')
                ->paginate(20);


            $data = [
                'services'  => $services,
                'pager'     => $serviceModel->pager,
                'service_type' => $serviceType
            ];

            return view('services/index', $data);
        } else {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    public function show($slug, $id)
    {
        $serviceModel = new ServiceModel();
        $service = $serviceModel->find($id);

        if (! $service) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($service->slug !== $slug) {
            return $this->moved(url_to('services.show', $service->slug, $service->id));
        }

        $serviceTypeModel = new ServiceTypeModel();
        $serviceType    = $serviceTypeModel->find($service->service_type_id);
        $data = [
            'service'      => $service,
            'service_type' => $serviceType,
            'canonicalUrl' => !empty($service->canonical_url) ? $service->canonical_url : current_url(),
            'metaRobots'   => trim(($service->meta_robots_index ?: 'index') . ', ' . ($service->meta_robots_follow ?: 'follow')),
        ];

        return view('services/show', $data);
    }
}
