<?php

namespace App\Models;

use App\Entities\Category;
use App\Libraries\Upload;
use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $returnType    = \App\Entities\Category::class;
    protected $allowedFields = [
        'name',
        'slug',
        'parent_id',
        'image_url',
        'sorted',
        'home_sorted',
        'popular',
        'description',  
        'content'
    ];
    protected $beforeDelete = ['deleteCategory'];

    public function deleteCategory(array $data)
    {
        if (isset($data['id'])) {
            $id = $data['id'];
            $categoryModel = new CategoryModel();
            $categoryModel->where(['parent_id' => $id])->delete();
        }
    }
}
