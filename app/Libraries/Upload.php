<?php

namespace App\Libraries;

use App\Models\PhotoModel;

class Upload
{
    /** Loại ảnh được nhận, xác định theo nội dung file chứ không theo tên. */
    private const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    public static function upload($file)
    {
        if ($file && !$file->isValid() && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            throw new UploadException('Ảnh quá lớn hoặc tải lên bị lỗi.', 400);
        }
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $extension = self::IMAGE_TYPES[$file->getMimeType()] ?? null;
            if ($extension === null) {
                throw new UploadException('Chỉ nhận ảnh JPG, PNG, GIF hoặc WebP.', 400);
            }

            $photoModel = new PhotoModel();
            $data = [
                'name'       => $file->getClientName(),
                'image_size' => $file->getSize()
            ];
            $originalName = pathinfo($file->getName(), PATHINFO_FILENAME);
            $imageRoot = 'uploads/';
            $slugName = url_title($originalName, '-', true);
            $newName = $slugName . time() . '.' . $extension;
            $file->move($imageRoot, $newName);
            $filepath = $newName;
            $data['image_url'] = $filepath;
            $photoModel->insert($data);
            WebpImage::make($newName);

            return $filepath;
        } else {
            return null;
        }
    }

    public static function destroyPhoto($url)
    {
        $photoModel = new PhotoModel();
        $photo = $photoModel->where('image_url', $url)->first();
        if ($photo) {
            $photoImage = $photo->image_url;
            $photoModel->delete($photo->id);
            if (realpath('uploads/' . $photoImage))
                unlink('uploads/' . $photoImage);
            WebpImage::delete($photoImage);
        }
    }
}
