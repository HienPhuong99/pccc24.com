<?php

namespace App\Libraries;

use CodeIgniter\Files\File;
use App\Models\PhotoModel;

class Upload
{
    public static function upload($file)
    {
        if ($file->isValid() && !$file->hasMoved()) {
            $photoModel = new PhotoModel();
            $data = [
                'name'       => $file->getClientName(),
                'image_size' => $file->getSize()
            ];
            //$randomName = $file->getRandomName();
            $originalName = pathinfo($file->getName(), PATHINFO_FILENAME);
            $extension = $file->getExtension();
            $imageRoot = 'uploads/';
            $slugName = url_title($originalName, '-', true);
            $newName = $slugName . time() . '.' . $extension;
            $file->move($imageRoot, $newName);
            $filepath = $newName;
            $data['image_url'] = $filepath;
            $photoModel->insert($data);

            return $filepath;
        } else {
            return null;
        }
    }

    public static function destroyPhoto($url)
    {
        $photoModel = new PhotoModel();
        $photo = $photoModel->where('id', $url)->orWhere('image_url', $url)->first();
        if ($photo) {
            $photoImage = $photo->image_url;
            $photoModel->delete($photo->id);
            if (realpath('uploads/' . $photoImage))
                unlink('uploads/' . $photoImage);
        }
    }
}
