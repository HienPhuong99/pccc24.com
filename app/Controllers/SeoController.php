<?php

namespace App\Controllers;

/**
 * sitemap.xml và llms.txt sinh từ dữ liệu, nên không bao giờ cũ.
 */
class SeoController extends BaseController
{
    public function sitemap()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($this->urls() as $row) {
            $time = strtotime((string) $row['updated']);
            $xml .= '<url><loc>' . htmlspecialchars($row['url'], ENT_XML1) . '</loc>' . ($time > 0 ? '<lastmod>' . date('c', $time) . '</lastmod>' : '') . "</url>\n";
        }

        return $this->response->setContentType('application/xml')->setBody($xml . '</urlset>');
    }

    public function llms()
    {
        $get  = static fn ($key) => plain(getSettingKey($key, false));
        $text = '# ' . ($get('site_title') ?: 'PCCC24') . "\n\n";
        $text .= $get('site_description') !== '' ? '> ' . $get('site_description') . "\n\n" : '';
        foreach (['company' => 'Doanh nghiệp', 'address' => 'Địa chỉ', 'phone_sale' => 'Hỗ trợ bán hàng', 'phone_technique' => 'Hỗ trợ kỹ thuật', 'email' => 'Email', 'gpkd' => 'GPKD'] as $key => $label) {
            $text .= $get($key) !== '' ? "- {$label}: " . $get($key) . "\n" : '';
        }

        $group = '';
        foreach ($this->urls() as $row) {
            if ($row['group'] === 'Sản phẩm') {
                continue; // hàng trăm sản phẩm đã có trong sitemap.xml
            }
            if ($row['group'] !== $group) {
                $group = $row['group'];
                $text .= "\n## {$group}\n\n";
            }
            $text .= '- [' . plain($row['name']) . '](' . $row['url'] . ")\n";
        }

        return $this->response->setContentType('text/plain')->setBody($text . "\n## Khác\n\n- [Sitemap đầy đủ](" . base_url('sitemap.xml') . ")\n");
    }

    /** Mọi trang được phép lập chỉ mục. */
    private function urls(): array
    {
        $urls = [];
        $add  = static function ($group, $name, $url, $updated = null) use (&$urls) {
            $urls[] = compact('group', 'name', 'url', 'updated');
        };
        $db = db_connect();
        // Bỏ bài đặt noindex hoặc có canonical trỏ sang trang khác
        $indexable = static fn ($row, $url) => ($row->meta_robots_index ?: 'index') === 'index' && ($row->canonical_url ?: $url) === $url;

        $add('Trang chính', 'Trang chủ', base_url());
        $add('Trang chính', 'Sản phẩm', url_to('products.index'));
        $add('Trang chính', 'Dịch vụ', url_to('services.index'));
        $add('Trang chính', 'Tin tức', url_to('articles.index'));
        $add('Trang chính', 'Liên hệ', url_to('contacts'));

        foreach ($db->table('categories')->select('name, slug, updated_at')->orderBy('sorted')->get()->getResult() as $row) {
            $add('Danh mục sản phẩm', $row->name, url_to('categories.show', $row->slug), $row->updated_at);
        }
        foreach ($db->table('service_types')->select('name, slug')->where('enabled', 1)->orderBy('sorted')->get()->getResult() as $row) {
            $add('Dịch vụ', $row->name, url_to('services.category', $row->slug));
        }
        foreach (['services' => 'Dịch vụ', 'articles' => 'Tin tức'] as $table => $group) {
            foreach ($db->table($table)->select('id, name, slug, updated_at, created_at, meta_robots_index, canonical_url')->orderBy('id', 'DESC')->get()->getResult() as $row) {
                $url = url_to($table . '.show', $row->slug, $row->id);
                if ($indexable($row, $url)) {
                    $add($group, $row->name, $url, $row->updated_at ?: $row->created_at);
                }
            }
        }
        foreach ($db->table('pages')->select('name, slug, url, updated_at')->get()->getResult() as $row) {
            if (empty($row->url)) {
                $add('Thông tin công ty', $row->name, url_to('pages.show', $row->slug), $row->updated_at);
            }
        }
        foreach ($db->table('products')->select('id, name, slug, updated_at, created_at')->orderBy('id', 'DESC')->get()->getResult() as $row) {
            $add('Sản phẩm', $row->name, url_to('products.show', $row->slug, $row->id), $row->updated_at ?: $row->created_at);
        }

        return $urls;
    }
}
