<?php

use function PHPSTORM_META\map;

use App\Models\ServiceTypeModel;

if (!function_exists('imagePath')) {
    function imagePath($string = '')
    {
        if (empty($string)) {
            return base_url('images/no-image.png');
        }
        if (str_starts_with($string, 'http://') || str_starts_with($string, 'https://')) {
            return $string;
        }
        return base_url('uploads/' . ltrim($string, '/'));
    }
}

if (!function_exists('pageTypeCategory')) {
    function pageTypeCategory()
    {
        return [
            "article" => "Tin tức",
            "service" => "Dịch vụ",
            "footer" => "Footer",
            "other" => "Khác"
        ];
    }
}

if (!function_exists('serviceType')) {
    function serviceType()
    {
        $pageTypeModel  = new ServiceTypeModel();
        return $pageTypeModel->select("id, name, slug, enabled")
            ->where('enabled', 1)
            ->orderBy('sorted', 'ASC')
            ->findAll();
    }
}

function getServiceType($slug)
{
    foreach (serviceType() as $type) {
        if ($type['slug'] == $slug) {
            return $type;
            break;
        }
    }
    return null;
}

function getServiceTypeById($id)
{
    foreach (serviceType() as $type) {
        if ($type['id'] == $id) {
            return $type;
            break;
        }
    }
    return null;
}

function priceFormat($price)
{
    return number_format($price, 0, ',', '.');
}

function timeString($str, $h = false)
{
    $date = date_create($str);
    if ($h)
        return date_format($date, 'H:i:s d/m/Y');
    else
        return date_format($date, 'd/m/Y');
}
