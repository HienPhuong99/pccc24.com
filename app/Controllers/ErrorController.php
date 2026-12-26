<?php

namespace App\Controllers;

class ErrorController extends BaseController
{
    public function index(): string
    {
        $this->response->setStatusCode(404);
        return view('errors/notfound', ['metaRobots' => 'noindex, follow', 'canonicalUrl' => false]);
    }
}
