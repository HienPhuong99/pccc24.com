<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponsableInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** File tải lên không hợp lệ: trả mã lỗi 400 kèm lý do cho form quản trị. */
class UploadException extends \RuntimeException implements ResponsableInterface
{
    public function getResponse(): ResponseInterface
    {
        return service('response')->setStatusCode(400)->setJSON(['message' => $this->getMessage()]);
    }
}
