<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;

class AuthController extends AdminBaseController
{
    use ResponseTrait;
    // Login
    public function login()
    {
        return view('admin/auth/login');
    }

    // Save login
    public function saveLogin()
    {
        $validation = $this->validate([
            'email'     => 'required|valid_email',
            'password'  => 'required'
        ]);

        if (!$validation) {
            return $this->respond(['errors' => $this->validator->getErrors()], 400);
        }

        // Rate limiting — chống brute force
        $ip = $this->request->getIPAddress();
        $cache = \Config\Services::cache();
        $cacheKey = 'login_attempts_' . md5($ip);
        $attempts = (int) $cache->get($cacheKey);

        if ($attempts >= 5) {
            log_message('warning', "SECURITY: Login blocked for IP {$ip} — too many attempts");
            return $this->respond([
                'errors' => ['email' => 'Quá nhiều lần đăng nhập thất bại. Vui lòng thử lại sau 15 phút.']
            ], 429);
        }

        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = strval($this->request->getPost('password'));

        $user = $userModel->where('email', $email)->first();

        // Kiểm tra user tồn tại trước khi verify password
        if (!$user || !password_verify($password, $user->password)) {
            // Tăng số lần thất bại, giữ 15 phút
            $cache->save($cacheKey, $attempts + 1, 900);
            log_message('warning', "SECURITY: Failed login attempt for email '{$email}' from IP {$ip}");
            return $this->respond(['errors' => ['email' => 'Email hoặc mật khẩu không đúng']], 400);
        }

        // Đăng nhập thành công — xóa bộ đếm
        $cache->delete($cacheKey);

        // Đổi mã phiên để mã có từ trước khi đăng nhập không dùng lại được
        session()->regenerate(true);
        // Mã lượt đăng nhập: xóa khi đăng xuất, để mọi mã phiên cũ của lượt này hết hiệu lực
        $loginId = bin2hex(random_bytes(16));
        $cache->save('admin_login_' . $loginId, 1, 0);
        session()->set('admin_login_id', $loginId);
        session()->set('admin_logined', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);

        return $this->respond(['redirect' => route_to('admin')]);
    }

    /**
     * Logout
     */
    public function logout()
    {
        if ($loginId = session()->get('admin_login_id')) {
            cache()->delete('admin_login_' . $loginId);
        }
        session()->remove(['admin_logined', 'admin_login_id']);
        return redirect()->to('/admin/login');
    }
}
