<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * SpamQueryStringFilter
 *
 * Chặn các request có query string rác/spam (ví dụ: ?prize/18650319, ?promo/abc)
 * mà bot bên ngoài tạo ra để lợi dụng Google index.
 *
 * Chiến lược: WHITELIST — chỉ cho phép các query parameter đã biết,
 * chặn tất cả query lạ + query dạng path (không có dấu "=").
 */
class SpamQueryStringFilter implements FilterInterface
{
    /**
     * Whitelist các query parameter key hợp lệ (lowercase).
     * Bất kỳ parameter nào không nằm trong danh sách này sẽ bị chặn.
     *
     * Để thêm parameter mới, chỉ cần thêm vào mảng này.
     */
    private const ALLOWED_PARAMS = [
        // ── App parameters ────────────────────────────────
        'q',            // Tìm kiếm sản phẩm, ảnh
        'sorted',       // Sắp xếp danh mục sản phẩm
        'page',         // Phân trang (CI4 Pager)
        'page_type',    // Lọc loại trang (admin)

        // ── Marketing / Tracking parameters ───────────────
        // (mọi khóa bắt đầu bằng utm_ đều được phép, xem before())
        'fbclid',       // Facebook Click ID
        'mibextid',     // Facebook app
        'igsh',         // Instagram
        'igshid',
        'gclid',        // Google Click ID
        'gclsrc',
        'dclid',
        'gbraid',       // Google Ads (iOS)
        'wbraid',
        'gad_source',   // Google Ads tự gắn thẻ
        'gad_campaignid',
        'srsltid',      // Google Merchant Center
        '_gl',          // Google Analytics liên miền
        '_ga',
        'ttclid',       // TikTok
        'zarsrc',       // Zalo
        'msclkid',      // Microsoft/Bing Click ID
        'ref',          // Referral tracking
        'campaignid',   // ValueTrack của Google Ads khi tắt tự gắn thẻ
        'adgroupid',
        'keyword',
        'matchtype',
        'device',
        'network',
        'creative',
        'sfnsn',        // Facebook trên di động
    ];

    /** Có một trong các tham số này thì là lượt vào từ quảng cáo hoặc từ công cụ kiểm tra thẻ của Google */
    private const AD_PARAMS = ['gclid', 'gbraid', 'wbraid', 'gad_source', 'gad_campaignid', 'fbclid', 'ttclid', 'msclkid', 'zarsrc', 'utm_source', 'utm_campaign', 'gtm_debug', 'gtm_preview'];

    /**
     * Các prefix spam phổ biến dùng trong query dạng path (không có "=").
     * Ví dụ: ?prize/18650319, ?lucky/xxx
     */
    private const SPAM_PREFIXES = [
        'prize',
        'promo',
        'gift',
        'lucky',
        'voucher',
        'khuyenmai',
        'tragiai',
        'bonus',
        'reward',
        'win',
        'casino',
        'slot',
        'bet',
        'lottery',
        'jackpot',
    ];

    /**
     * Chạy trước mọi controller. Kiểm tra query string và trả 404 nếu không hợp lệ.
     *
     * @param RequestInterface $request
     * @param mixed            $arguments
     *
     * @return void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $queryString = $_SERVER['QUERY_STRING'] ?? '';

        // Không có query string → cho qua
        if ($queryString === '') {
            return;
        }

        // ── 1. Phát hiện query string dạng path (không có dấu "=") ──
        //    Ví dụ: ?prize/18650319, ?random/path/here
        if (strpos($queryString, '=') === false) {
            // Kiểm tra spam prefix đã biết
            $firstSegment = strtolower(explode('/', $queryString)[0]);
            if (in_array($firstSegment, self::SPAM_PREFIXES, true)) {
                throw PageNotFoundException::forPageNotFound();
            }

            // Bất kỳ query dạng path (chứa "/") mà không có "=" → chặn
            if (strpos($queryString, '/') !== false) {
                throw PageNotFoundException::forPageNotFound();
            }

            // Query không có "=" cũng không có "/" → kiểm tra whitelist
            // Ví dụ: ?randomword → parse_str tạo key "randomword" với value ""
        }

        // ── 2. Validate tất cả query parameter keys theo whitelist ──
        parse_str($queryString, $params);
        // Khách bấm quảng cáo hoặc người kiểm tra thẻ: mẫu theo dõi có thể gắn thêm tham số bất kỳ,
        // chặn là mất tiền quảng cáo. Trang vẫn có canonical sạch nên không ảnh hưởng SEO.
        if (array_intersect_key(array_change_key_case($params), array_flip(self::AD_PARAMS))) {
            return;
        }
        foreach (array_keys($params) as $key) {
            $lowerKey = strtolower((string) $key);
            if (! str_starts_with($lowerKey, 'utm_') && !in_array($lowerKey, self::ALLOWED_PARAMS, true)) {
                throw PageNotFoundException::forPageNotFound();
            }
        }
    }

    /**
     * Không cần xử lý gì sau controller.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing needed
    }
}
