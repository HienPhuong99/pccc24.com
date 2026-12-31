<?php

use App\Libraries\WebpImage;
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

/**
 * Thuộc tính src, srcset, sizes, width, height của một ảnh trong uploads/.
 * src luôn là ảnh gốc (Google Hình ảnh và link chia sẻ giữ nguyên), trình duyệt tự chọn bản WebP vừa màn hình.
 * width/height để trang không nhảy khi ảnh tải xong.
 */
function imageAttrs($image, string $sizes = '100vw'): string
{
    $html = 'src="' . esc(imagePath($image)) . '"';
    $path = uploadPath((string) $image);
    $size = $path === null ? false : @getimagesize(FCPATH . 'uploads/' . $path);
    if (! $size) {
        return $html;
    }
    $sources = WebpImage::sources($path, $size[0]);
    if ($sources !== []) {
        $html .= ' srcset="' . implode(', ', array_map(static fn ($w, $url) => "{$url} {$w}w", array_keys($sources), $sources)) . '" sizes="' . $sizes . '"';
    }

    return $html . ' ' . $size[3];
}

/** Đường dẫn trong uploads/ của một ảnh (tên file hoặc URL của trang này), null nếu là ảnh nơi khác hoặc không có */
function uploadPath(string $image): ?string
{
    $path = rawurldecode(html_entity_decode($image, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $host = preg_quote((string) parse_url(base_url(), PHP_URL_HOST), '#');
    $path = preg_replace("#^(https?:)?//((www\\.)?pccc24\\.com|{$host})(:\\d+)?/uploads/|^(\\.\\./|/)*uploads/#i", '', $path);
    $path = ltrim($path, '/');

    return $path === '' || str_contains($path, '..') || str_contains($path, '://') || ! is_file(FCPATH . 'uploads/' . $path) ? null : $path;
}

/** Các số của công ty: phần Cài đặt, hộp hỗ trợ và số thứ hai trong khối liên hệ cuối bài (không có trong Cài đặt) */
function ownPhones(): array
{
    static $own;
    if ($own === null) {
        $text = implode(' | ', [getSettingKey('phone'), getSettingKey('phone_sale'), getSettingKey('phone_technique'), ...array_column(getSupports(), 'content')]);
        preg_match_all('/\d[\d. ]{7,}\d/', $text, $found);
        $own = ['0888357114', ...preg_replace('/\D/', '', $found[0])];
    }

    return $own;
}

/** Số của công ty nằm trong bài dạng chữ thường: bọc link gọi, chữ giữ nguyên. Số của nơi khác không đụng tới. */
function linkOwnPhones(string $html, ?array $own = null): string
{
    return preg_replace_callback('~<(a|script|style)\b.*?</\1>(*SKIP)(*F)|<[^>]+>(*SKIP)(*F)|(?<![\d.])0\d(?:[. ]?\d){8,9}(?!\d)~is', static function ($m) use ($own) {
        $number = preg_replace('/\D/', '', $m[0]);

        return in_array($number, $own ?? ownPhones(), true) ? '<a class="tel-text" href="tel:' . $number . '">' . $m[0] . '</a>' : $m[0];
    }, $html) ?? $html;
}

/** Link gọi trong bài: bỏ dấu cách thừa trong số; link chỉ có ảnh thì thêm tên cho trình đọc màn hình */
function fixPhoneLinks(string $html): string
{
    return preg_replace_callback('~<a\b([^>]*?)\shref\s*=\s*(["\'])\s*tel:([^"\']*)\2([^>]*)>(.*?)</a>~is', static function ($m) {
        $number = preg_replace('/[^\d+]/', '', rawurldecode($m[3]));
        if ($number === '') {
            return $m[0];
        }
        $named = plain($m[5]) !== '' || stripos($m[1] . $m[4], 'aria-label') !== false;

        return "<a{$m[1]} href=\"tel:{$number}\"" . ($named ? '' : ' aria-label="Gọi ' . $number . '"') . "{$m[4]}>{$m[5]}</a>";
    }, $html) ?? $html;
}

/** Nội dung soạn trong trang quản trị: thêm cỡ ảnh, bản WebP và tải chậm; chữ và bố cục giữ nguyên. $first: ảnh đầu tiên nằm ngay đầu trang nên tải luôn */
function contentHtml($html, bool $first = true): string
{
    $html = linkOwnPhones(fixPhoneLinks((string) $html));

    return (string) preg_replace_callback('#<img\b[^>]*>#i', static function ($m) use (&$first) {
        $tag   = $m[0];
        $lazy  = ! $first;
        $first = false;
        $add   = $lazy && ! preg_match('/\sloading\s*=/i', $tag) ? ' loading="lazy"' : '';
        if (! preg_match('/\salt\s*=/i', $tag)) {
            $add .= ' alt=""';
        }
        if (! preg_match('/\ssrcset\s*=/i', $tag) && preg_match('/\ssrc\s*=\s*(["\'])(.*?)\1/is', $tag, $src) && ($path = uploadPath($src[2])) !== null) {
            // Người soạn đã đặt chiều rộng thì ảnh không bao giờ hiện lớn hơn
            $set   = preg_match('/\swidth\s*=\s*["\']?(\d+)(?!\d*%)/i', $tag, $w) ? "(max-width: {$w[1]}px) 100vw, {$w[1]}px" : '(min-width: 890px) 75vw, 100vw';
            $attrs = preg_replace('/^src="[^"]*"/', '', imageAttrs($path, $set));
            if (preg_match('/\s(width|height)\s*=/i', $tag)) {
                $height = ! preg_match('/\sheight\s*=/i', $tag) && $w && preg_match('/ width="(\d+)" height="(\d+)"$/', $attrs, $real) ? ' height="' . round($w[1] * $real[2] / $real[1]) . '"' : '';
                $attrs  = preg_replace('/ width="\d+" height="\d+"$/', '', $attrs) . $height;
            }
            $add .= rtrim($attrs);
        }

        return $add === '' ? $tag : preg_replace('#\s*/?>$#', $add . '>', $tag);
    }, (string) $html) ?: (string) $html;
}

/** Bốn biểu tượng Boxicons (giấy phép MIT) dùng ở trang khách, vẽ thẳng thay vì tải cả bộ font */
function icon(string $name, string $class = ''): string
{
    $paths = [
        'search' => 'M10 18a7.952 7.952 0 0 0 4.897-1.688l4.396 4.396 1.414-1.414-4.396-4.396A7.952 7.952 0 0 0 18 10c0-4.411-3.589-8-8-8s-8 3.589-8 8 3.589 8 8 8zm0-14c3.309 0 6 2.691 6 6s-2.691 6-6 6-6-2.691-6-6 2.691-6 6-6z',
        'hot' => 'M16.5 8c0 1.5-.5 3.5-2.9 4.3.7-1.7.8-3.4.3-5-.7-2.1-3-3.7-4.6-4.6-.4-.3-1.1.1-1 .7 0 1.1-.3 2.7-2 4.4C4.1 10 3 12.3 3 14.5 3 17.4 5 21 9 21c-4-4-1-7.5-1-7.5.8 5.9 5 7.5 7 7.5 1.7 0 5-1.2 5-6.4 0-3.1-1.3-5.5-2.4-6.9-.3-.5-1-.2-1.1.3',
        'cog' => 'M12 16c2.206 0 4-1.794 4-4s-1.794-4-4-4-4 1.794-4 4 1.794 4 4 4zm0-6c1.084 0 2 .916 2 2s-.916 2-2 2-2-.916-2-2 .916-2 2-2z m2.845 16.136 1 1.73c.531.917 1.809 1.261 2.73.73l.529-.306A8.1 8.1 0 0 0 9 19.402V20c0 1.103.897 2 2 2h2c1.103 0 2-.897 2-2v-.598a8.132 8.132 0 0 0 1.896-1.111l.529.306c.923.53 2.198.188 2.731-.731l.999-1.729a2.001 2.001 0 0 0-.731-2.732l-.505-.292a7.718 7.718 0 0 0 0-2.224l.505-.292a2.002 2.002 0 0 0 .731-2.732l-.999-1.729c-.531-.92-1.808-1.265-2.731-.732l-.529.306A8.1 8.1 0 0 0 15 4.598V4c0-1.103-.897-2-2-2h-2c-1.103 0-2 .897-2 2v.598a8.132 8.132 0 0 0-1.896 1.111l-.529-.306c-.924-.531-2.2-.187-2.731.732l-.999 1.729a2.001 2.001 0 0 0 .731 2.732l.505.292a7.683 7.683 0 0 0 0 2.223l-.505.292a2.003 2.003 0 0 0-.731 2.733zm3.326-2.758A5.703 5.703 0 0 1 6 12c0-.462.058-.926.17-1.378a.999.999 0 0 0-.47-1.108l-1.123-.65.998-1.729 1.145.662a.997.997 0 0 0 1.188-.142 6.071 6.071 0 0 1 2.384-1.399A1 1 0 0 0 11 5.3V4h2v1.3a1 1 0 0 0 .708.956 6.083 6.083 0 0 1 2.384 1.399.999.999 0 0 0 1.188.142l1.144-.661 1 1.729-1.124.649a1 1 0 0 0-.47 1.108c.112.452.17.916.17 1.378 0 .461-.058.925-.171 1.378a1 1 0 0 0 .471 1.108l1.123.649-.998 1.729-1.145-.661a.996.996 0 0 0-1.188.142 6.071 6.071 0 0 1-2.384 1.399A1 1 0 0 0 13 18.7l.002 1.3H11v-1.3a1 1 0 0 0-.708-.956 6.083 6.083 0 0 1-2.384-1.399.992.992 0 0 0-1.188-.141l-1.144.662-1-1.729 1.124-.651a1 1 0 0 0 .471-1.108z',
        'error' => 'M11 7h2v7h-2zm0 8h2v2h-2z m21.707 7.293-5-5A.996.996 0 0 0 16 2H8a.996.996 0 0 0-.707.293l-5 5A.996.996 0 0 0 2 8v8c0 .266.105.52.293.707l5 5A.996.996 0 0 0 8 22h8c.266 0 .52-.105.707-.293l5-5A.996.996 0 0 0 22 16V8a.996.996 0 0 0-.293-.707zM20 15.586 15.586 20H8.414L4 15.586V8.414L8.414 4h7.172L20 8.414v7.172z',
    ];

    return '<svg class="icon ' . $class . '" viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="' . $paths[$name] . '"/></svg>';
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
