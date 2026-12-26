<?php

namespace App\Controllers\V1;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use App\Models\SupportModel;

class SupportController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $supportModel = new SupportModel();
        $supports = $supportModel->orderBy('sorted', 'ASC')->findAll();

        return $this->respond(['supports' => $supports]);
    }
}
