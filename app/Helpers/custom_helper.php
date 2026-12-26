<?php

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
        static $types;
        if ($types !== null) {
            return $types;
        }
        $pageTypeModel  = new ServiceTypeModel();
        return $types = $pageTypeModel->select("id, name, slug, enabled")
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

/** width/height thật của ảnh trong uploads/, để trang không nhảy khi ảnh tải xong */
function imageSize($string): string
{
    $file = FCPATH . 'uploads/' . rawurldecode(ltrim((string) $string, '/'));
    $size = is_file($file) ? @getimagesize($file) : false;

    return $size ? $size[3] : '';
}

/** Bọc số điện thoại trong chuỗi đã thoát ký tự bằng link gọi, giữ nguyên chữ hiển thị */
function phoneLinks(string $text): string
{
    return preg_replace_callback('/\+?\d[\d. ]{6,}\d/', static fn ($m) => '<a href="tel:' . preg_replace('/[^\d+]/', '', $m[0]) . '">' . $m[0] . '</a>', $text);
}

function emailLink(string $email): string
{
    return $email === '' ? '' : '<a href="mailto:' . $email . '">' . $email . '</a>';
}

function priceFormat($price)
{
    return number_format($price, 0, ',', '.');
}

function timeString($str, $h = false)
{
    if (empty($str)) {
        return '';
    }
    $date = date_create($str);
    if ($h)
        return date_format($date, 'H:i:s d/m/Y');
    else
        return date_format($date, 'd/m/Y');
}
