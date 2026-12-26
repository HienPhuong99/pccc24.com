<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $loginId = session()->get('admin_login_id');
        if (!session()->get('admin_logined') || !$loginId || !cache()->get('admin_login_' . $loginId)) {
            session()->remove(['admin_logined', 'admin_login_id']);
            return redirect()->to(route_to('admin/login'));
        }

        // Kiểm tra role nếu filter được gọi với arguments
        // Ví dụ trong Routes.php: ['filter' => 'auth-admin:super-admin']
        if (!empty($arguments)) {
            $userRole = session()->get('admin_role') ?? '';
            if (!in_array($userRole, $arguments, true)) {
                return redirect()->to('/admin')->with('error', 'Bạn không có quyền truy cập.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
