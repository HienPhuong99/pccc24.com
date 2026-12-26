<?php

namespace App\Commands;

use App\Libraries\WebpImage;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Tạo bản WebP cho ảnh đã có sẵn trong uploads/. Chạy lại bao nhiêu lần cũng được, chỉ làm phần còn thiếu. */
class TaoWebp extends BaseCommand
{
    protected $group       = 'PCCC24';
    protected $name        = 'anh:webp';
    protected $description = 'Tạo bản WebP nhiều cỡ cho ảnh trong uploads/';

    public function run(array $params)
    {
        $root  = FCPATH . 'uploads/';
        $files = new \RecursiveIteratorIterator(new \RecursiveCallbackFilterIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            static fn ($file) => $file->getFilename() !== WebpImage::DIR,
        ));
        $made = 0;
        foreach ($files as $file) {
            $path = strtr(substr($file->getPathname(), strlen($root)), '\\', '/');
            // _103.55x80.jpg là ảnh thu nhỏ của bản web cũ, không còn dùng
            if (preg_match('/\.(jpe?g|png|webp)$/i', $path) && ! preg_match('/_[\d.]+x[\d.]+\.\w+$/', $path)) {
                $made += WebpImage::make($path);
            }
        }
        CLI::write("Đã tạo {$made} ảnh WebP.");
    }
}
