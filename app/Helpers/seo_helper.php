<?php

/** HTML hoặc văn bản có thực thể -> một dòng chữ thuần. */
function plain($html): string
{
    // Dấu < không mở thẻ ("<300m2") phải giữ lại, nếu không strip_tags cắt mất phần sau
    $html = preg_replace('/<(?![a-z\/!?])/i', '&lt;', (string) $html);
    $text = html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text) ?? '');
}

/** Chữ thuần, đã thoát ký tự, dùng cho thẻ title và thuộc tính HTML. */
function plainEsc($html): string
{
    return esc(plain($html));
}

/** URL chuẩn của trang danh sách: giữ ?page=N từ trang 2, bỏ mọi tham số khác. */
function canonicalUrl($pager = null): string
{
    $page = $pager ? (int) $pager->getCurrentPage() : 1;

    return current_url() . ($page > 1 ? '?page=' . $page : '');
}

function jsonLd(array $data): string
{
    $json = json_encode(['@context' => 'https://schema.org'] + $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE);

    return '<script type="application/ld+json">' . $json . "</script>\n";
}

/** "Tên trang: mục 1, mục 2..." làm mô tả cho trang danh sách chưa có mô tả riêng. */
function listText(string $title, iterable $rows): string
{
    $names = [];
    foreach ($rows as $row) {
        $names[] = plain($row->name);
    }

    return $names === [] ? '' : $title . ': ' . implode(', ', $names);
}

/** @param array $items ['Tên' => 'URL', ...] theo đúng thứ tự đường dẫn hiển thị trên trang */
function breadcrumbLd(array $items): array
{
    $list = [];
    foreach (['Trang chủ' => base_url()] + $items as $name => $url) {
        $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'name' => plain($name), 'item' => $url];
    }

    return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

/** @param array $items ['URL' => 'Tên', ...] */
function itemListLd(string $name, array $items): array
{
    $list = [];
    foreach ($items as $url => $label) {
        $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'url' => $url, 'name' => plain($label)];
    }

    return ['@type' => 'CollectionPage', 'name' => plain($name), 'url' => current_url(),
        'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($list), 'itemListElement' => $list]];
}

/** Doanh nghiệp + website, chỉ lấy từ phần Cài đặt trong trang quản trị. */
function siteLd(): string
{
    $get     = static fn ($key) => plain(getSettingKey($key, false));
    $address = plain(preg_replace('/<p\b.*/is', '', (string) getSettingKey('address', false)));
    // Bỏ link mạng xã hội chưa trỏ tới trang riêng (ví dụ https://tiktok.com/)
    $social = array_filter(array_map($get, ['facebook', 'youtube', 'tiktok']), static fn ($url) => trim((string) parse_url($url, PHP_URL_PATH), '/') !== '');

    $contacts = [];
    foreach (['phone_sale' => 'sales', 'phone_technique' => 'technical support'] as $key => $type) {
        if ($get($key) !== '') {
            $contacts[] = ['@type' => 'ContactPoint', 'telephone' => $get($key), 'contactType' => $type, 'areaServed' => 'VN', 'availableLanguage' => 'vi'];
        }
    }

    return jsonLd(['@graph' => [
        array_filter([
            '@type'         => 'LocalBusiness',
            '@id'           => base_url('#doanh-nghiep'),
            'name'          => $get('company'),
            'alternateName' => 'PCCC24',
            'url'           => base_url(),
            'logo'          => $get('logo'),
            'image'         => $get('logo_seo') ?: $get('logo'),
            'telephone'     => $get('phone'),
            'email'         => $get('email'),
            'address'       => $address === '' ? null : ['@type' => 'PostalAddress', 'streetAddress' => $address, 'addressCountry' => 'VN'],
            'identifier'    => $get('gpkd') === '' ? null : ['@type' => 'PropertyValue', 'propertyID' => 'GPKD', 'value' => $get('gpkd')],
            'contactPoint'  => $contacts,
            'sameAs'        => array_values($social),
        ]),
        [
            '@type'           => 'WebSite',
            '@id'             => base_url('#website'),
            'url'             => base_url(),
            'name'            => 'PCCC24',
            'inLanguage'      => 'vi',
            'publisher'       => ['@id' => base_url('#doanh-nghiep')],
            'potentialAction' => ['@type' => 'SearchAction', 'target' => ['@type' => 'EntryPoint', 'urlTemplate' => url_to('products.search') . '?q={search_term_string}'], 'query-input' => 'required name=search_term_string'],
        ],
    ]]);
}

/**
 * Thẻ mô tả, Open Graph và JSON-LD của một trang (URL chuẩn do layout in).
 * Không có mô tả riêng thì lấy đoạn đầu nội dung đang hiển thị.
 */
function seoTags(string $title, $description = '', $image = null, string $type = 'website', array $ld = [], $content = ''): string
{
    $description = plain($description) ?: mb_strimwidth(plain($content), 0, 160, '…', 'UTF-8');
    $image       = $image ? imagePath($image) : (getSettingKey('logo_seo', false) ?: getSettingKey('logo'));
    $tags        = ['og:type' => $type, 'og:title' => plain($title), 'og:description' => $description, 'og:image' => $image];

    $html = $description === '' ? '' : '<meta name="description" content="' . esc($description) . "\">\n";
    foreach (array_filter($tags) as $property => $value) {
        $html .= '<meta property="' . $property . '" content="' . esc($value) . "\">\n";
    }

    return $html . "<meta name=\"twitter:card\" content=\"summary_large_image\">\n" . implode('', array_map('jsonLd', array_filter($ld)));
}

function rowListLd(string $name, array $rows, string $route): array
{
    $items = [];
    foreach ($rows as $row) {
        $items[url_to($route, $row->slug, $row->id)] = $row->name;
    }

    return itemListLd($name, $items);
}

function productListLd(string $name, array $products): array
{
    return rowListLd($name, $products, 'products.show');
}

/** Google báo lỗi Product không có giá, nên sản phẩm "Liên hệ" không in schema này. */
function productLd($product, $category, array $properties): ?array
{
    if (! ($product->price > 0)) {
        return null;
    }

    return array_filter([
        '@type'              => 'Product',
        '@id'                => current_url() . '#san-pham',
        'name'               => plain($product->name),
        'description'        => plain($product->description) ?: mb_strimwidth(plain($product->content), 0, 300, '…', 'UTF-8'),
        'image'              => $product->image_url ? imagePath($product->image_url) : null,
        'category'           => plain($category->name),
        'additionalProperty' => array_map(static fn ($p) => ['@type' => 'PropertyValue', 'name' => plain($p->name), 'value' => plain($p->content)], $properties),
        'offers'             => ['@type' => 'Offer', 'url' => current_url(), 'price' => (string) (float) $product->price, 'priceCurrency' => 'VND', 'seller' => ['@id' => base_url('#doanh-nghiep')]],
    ]);
}

function serviceLd($service): array
{
    return array_filter([
        '@type'       => 'Service',
        'name'        => plain($service->name),
        'description' => plain($service->description),
        'image'       => $service->image_url ? imagePath($service->image_url) : null,
        'url'         => current_url(),
        'areaServed'  => 'VN',
        'provider'    => ['@id' => base_url('#doanh-nghiep')],
    ]);
}

function articleLd($article): array
{
    $iso = static fn ($time) => $time ? date('c', strtotime($time)) : null;

    return array_filter([
        '@type'            => 'Article',
        'headline'         => plain($article->name),
        'description'      => plain($article->description),
        'image'            => $article->image_url ? imagePath($article->image_url) : null,
        'datePublished'    => $iso($article->created_at),
        'dateModified'     => $iso($article->updated_at ?: $article->created_at),
        'inLanguage'       => 'vi',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => current_url()],
        'author'           => ['@type' => 'Person', 'name' => 'Nguyễn Phú Toàn', 'url' => url_to('pages.show', 'tac-gia-nguyen-phu-toan')],
        'publisher'        => ['@id' => base_url('#doanh-nghiep')],
    ]);
}
