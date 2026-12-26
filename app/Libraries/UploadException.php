<?php

namespace App\Libraries;

use CodeIgniter\Exceptions\HTTPExceptionInterface;

/** File tải lên không hợp lệ: trả mã lỗi 400 thay vì 500. */
class UploadException extends \RuntimeException implements HTTPExceptionInterface
{
}
