<?php

namespace App\Libraries;

/**
 * Bản WebP nhiều cỡ của ảnh trong uploads/, đặt ở uploads/_w/<rộng>/<tên ảnh gốc>.webp.
 * Ảnh gốc không bao giờ bị đổi; thiếu bản WebP thì trang tự dùng ảnh gốc.
 */
class WebpImage
{
    public const DIR    = '_w';
    public const WIDTHS = [200, 400, 640, 960, 1600];
    private const QUALITY  = 84;
    private const MIN_SIZE = 12_000; // ảnh nhỏ hơn thì không đáng đổi

    /** Tạo các bản còn thiếu, trả về số bản vừa tạo. Ảnh động và ảnh hỏng được bỏ qua. */
    public static function make(string $path): int
    {
        $source = FCPATH . 'uploads/' . $path;
        $info   = is_file($source) ? @getimagesize($source) : false;
        if (! $info || ! function_exists('imagewebp') || filesize($source) < self::MIN_SIZE || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return 0;
        }
        [$width, $height] = $info;
        // GD cần khoảng 5 byte mỗi điểm ảnh, hai lần khi thu nhỏ; ảnh quá lớn so với bộ nhớ thì chỉ dùng bản gốc
        $memory = ini_get('memory_limit');
        $limit  = (int) $memory * (stripos($memory, 'G') ? 1024 ** 3 : 1024 ** 2);
        if ($limit > 0 && memory_get_usage() + $width * $height * 10 > $limit) {
            return 0;
        }

        $image = null;
        $made  = 0;
        foreach (self::widths($width) as $w) {
            $target = self::file($path, $w);
            if (is_file($target) && filemtime($target) >= filemtime($source)) {
                continue;
            }
            $image ??= @imagecreatefromstring((string) file_get_contents($source));
            if (! $image) {
                return $made;
            }
            imagepalettetotruecolor($image);
            $copy = $image;
            if ($w !== $width) {
                // imagecopyresampled giữ chi tiết tốt hơn hẳn imagescale khi thu nhỏ nhiều
                $h    = max(1, (int) round($height * $w / $width));
                $copy = imagecreatetruecolor($w, $h);
                imagealphablending($copy, false);
                imagecopyresampled($copy, $image, 0, 0, 0, 0, $w, $h, $width, $height);
            }
            imagesavealpha($copy, true);
            is_dir(dirname($target)) || @mkdir(dirname($target), 0755, true);
            // Ghi ra file tạm rồi đổi tên để khách không bao giờ nhận ảnh dở dang
            $temp = $target . '.' . getmypid();
            if (@imagewebp($copy, $temp, self::QUALITY) && filesize($temp) > 0 && filesize($temp) < filesize($source)) {
                rename($temp, $target);
                $made++;
            } else {
                @unlink($temp);
            }
        }

        return $made;
    }

    public static function delete(string $path): void
    {
        foreach (glob(FCPATH . 'uploads/' . self::DIR . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $file = $dir . '/' . $path . '.webp';
            is_file($file) && unlink($file);
        }
    }

    /** @return array<int, string> [rộng => URL] các bản đang có, thêm ảnh gốc khi chưa có bản WebP đủ cỡ */
    public static function sources(string $path, int $width): array
    {
        $list = [];
        foreach (self::widths($width) as $w) {
            if (is_file(self::file($path, $w))) {
                $list[$w] = self::url(self::DIR . '/' . $w . '/' . $path . '.webp');
            }
        }
        if ($list !== [] && ! isset($list[min($width, max(self::WIDTHS))])) {
            $list[$width] = self::url($path);
        }

        return $list;
    }

    private static function widths(int $width): array
    {
        $list = array_filter(self::WIDTHS, static fn ($w) => $w < $width);
        if ($width <= max(self::WIDTHS)) {
            $list[] = $width;
        }

        return $list;
    }

    private static function file(string $path, int $width): string
    {
        return FCPATH . 'uploads/' . self::DIR . '/' . $width . '/' . $path . '.webp';
    }

    /** srcset ngăn cách bằng dấu phẩy và khoảng trắng nên tên file phải được mã hóa */
    private static function url(string $path): string
    {
        return '/uploads/' . implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}
