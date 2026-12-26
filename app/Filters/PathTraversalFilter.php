<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * PathTraversalFilter
 *
 * Chặn các URI chứa path traversal patterns hoặc nhắm vào file nhạy cảm.
 * Bảo vệ khỏi double-encoding attack và directory traversal.
 */
class PathTraversalFilter implements FilterInterface
{
    /**
     * Patterns nguy hiểm trong URI (đã decode).
     */
    private const DANGEROUS_PATTERNS = [
        '..',           // Path traversal
        './',           // Relative path
        '\\',           // Backslash traversal (Windows)
        '%00',          // Null byte (double encoded)
        '%25',          // Double-encoded percent
    ];

    /**
     * URI paths thường bị scan bởi bot/attacker.
     * Kiểm tra case-insensitive.
     */
    private const BLOCKED_PATHS = [
        '.env',
        '.git',
        '.htaccess',
        'wp-login',
        'wp-admin',
        'wp-content',
        'xmlrpc',
        'phpmyadmin',
        'phpinfo',
        'adminer',
        'composer.json',
        'composer.lock',
        'package.json',
        '.vscode',
    ];

    /**
     * Chạy trước mọi controller. Chặn URI nguy hiểm.
     *
     * @param RequestInterface $request
     * @param mixed            $arguments
     *
     * @return void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $uri = $request->getUri()->getPath();

        // Kiểm tra dangerous patterns
        foreach (self::DANGEROUS_PATTERNS as $pattern) {
            if (strpos($uri, $pattern) !== false) {
                throw PageNotFoundException::forPageNotFound();
            }
        }

        // Kiểm tra blocked paths (case-insensitive)
        $uriLower = strtolower($uri);
        foreach (self::BLOCKED_PATHS as $blocked) {
            if (strpos($uriLower, $blocked) !== false) {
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
