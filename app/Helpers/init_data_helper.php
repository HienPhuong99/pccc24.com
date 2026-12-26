<?php

use App\Models\PageTypeModel;
use App\Models\CategoryModel;
use App\Models\PageModel;
use App\Models\SettingModel;
use App\Models\SupportModel;
use CodeIgniter\Database\BaseBuilder;

function getSettingKey($key, $escape = true)
{
    // Fallback mặc định cho các key quan trọng — chống bị sửa DB
    $defaults = [
        'site_title'      => 'PCCC Hoàng Quân Phát - Thiết bị phòng cháy chữa cháy',
        'company'         => 'CÔNG TY TNHH MTV HOÀNG QUÂN PHÁT',
        'phone'           => '0982765114',
        'email'           => 'hoangquanphat@gmail.com',
        'tiktok'          => 'https://www.tiktok.com/',
    ];

    $cache = \Config\Services::cache();
    $value = $cache->get($key);

    if (!$value) {
        $settingModel = new SettingModel();
        $setting = $settingModel->where('setting_key', $key)->first();
        if ($setting) {
            $value = $setting->setting_value;
            $cache->save($key, $value);
        } else {
            $value = $defaults[$key] ?? '';
        }
    }

    // Phát hiện nội dung bất thường (ký tự Nhật/Trung/Hàn) — dấu hiệu bị hack
    if ($value && preg_match('/[\x{3000}-\x{9FFF}\x{F900}-\x{FAFF}\x{AC00}-\x{D7AF}]/u', $value)) {
        log_message('critical', "SECURITY: Setting '{$key}' contains suspicious characters: " . mb_substr($value, 0, 100));
        $value = $defaults[$key] ?? '';
    }

    // Escape output chống XSS (trừ trường hợp là URL ảnh/link)
    if ($escape && !in_array($key, ['logo', 'facebook', 'twitter', 'youtube', 'tiktok'])) {
        return esc($value);
    }

    return $value;
}

/** Các kênh liên hệ của hộp hỗ trợ, theo thứ tự sắp trong trang quản trị */
function getSupports(): array
{
    static $supports;

    return $supports ??= (new SupportModel())->orderBy('sorted', 'ASC')->findAll();
}

function supportLink($support): string
{
    $content = trim((string) $support->content);
    $number  = preg_replace('/[^\d+]/', '', $content);

    return match ($support->support_type) {
        'phone'         => 'tel:' . $number,
        'zalo'          => 'https://zalo.me/' . preg_replace('/[\s.]/', '', $content),
        'messenger'     => 'https://m.me/' . $content,
        'mail', 'email' => 'mailto:' . $content,
        default         => '',
    };
}

function getInitCategory()
{
    static $roots;
    if ($roots !== null) {
        return $roots;
    }
    // Get Category
    $categoryModel = new CategoryModel();
    $categories = $categoryModel->select("id,slug,name,parent_id")->orderBy('sorted', 'ASC')->findAll();
    $roots = [];
    foreach ($categories as $ct) {
        if (empty($ct->parent_id)) {
            $childrens = [];
            foreach ($categories as $ct2) {
                if ($ct2->parent_id == $ct->id) {
                    $childrens[] = $ct2;
                }
            }
            $ct->childrens = $childrens;
            $roots[] = $ct;
        }
    }
    return $roots;
}

function getInitMainMenu()
{
    // Get menu
    $pageTypeModel  = new PageTypeModel();
    return $pageTypeModel->select("id, name, slug, category, position")
        ->where('position', 1)
        ->orderBy('sorted', 'ASC')
        ->findAll();
}

function getInitFooter()
{
    // Get menu
    $pageTypeModel  = new PageTypeModel();
    $footerMenu     = $pageTypeModel->whereIn('position', [2, 3])->orderBy('sorted', 'ASC')->findAll();
    $pageModel      = new PageModel();
    $pages          = $pageModel->whereIn('page_type_id', static function (BaseBuilder $builder) {
        $builder->select('id')->from('page_types')->whereIn('position', [2, 3]);
    })->where('slug NOT LIKE', 'tac-gia-%')
    ->findAll();

    $results = [];
    foreach ($footerMenu as $menu) {
        $menuPages = [];
        foreach ($pages as $page) {
            if ($page->page_type_id == $menu->id) {
                $menuPages[] = $page;
            }
        }
        $menu->pages = $menuPages;
        $results[] = $menu;
    }

    return $results;
}
