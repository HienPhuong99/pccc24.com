<?php

use App\Models\PageTypeModel;
use App\Models\CategoryModel;
use App\Models\PageModel;
use App\Models\SettingModel;
use App\Models\SupportModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\UserAgent;

function checkMobileAgent()
{
    $agent = new UserAgent();
    return $agent->isMobile();
}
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

function getZaloSupports()
{
    $supportModel = new SupportModel();
    $supports = $supportModel->where('support_type', 'zalo')->orderBy('sorted', 'ASC')->findAll();

    return $supports;
}

function getInitCategory()
{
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
    $footerMenu     = $pageTypeModel->where('position', 2)->findAll();
    $pageModel      = new PageModel();
    $pages          = $pageModel->whereIn('page_type_id', static function (BaseBuilder $builder) {
        $builder->select('id')->from('page_types')->where('position', 2);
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
