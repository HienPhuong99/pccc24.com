<?php
header('Content-Type: text/plain; charset=utf-8');

$root = dirname(__DIR__); // Quét toàn bộ thư mục cha public_html
echo "Bắt đầu quét thư mục: " . $root . "\n\n";

$modified_files = [];
$suspicious_files = [];

function scan_dir($dir) {
    global $modified_files, $suspicious_files, $root;
    
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($path)) {
            if ($item === '.git' || $item === 'writable' || $item === 'node_modules') continue;
            scan_dir($path);
        } else {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            if ($ext === 'php' || $ext === 'htaccess' || $item === '.htaccess') {
                $mtime = filemtime($path);
                $days_ago = (time() - $mtime) / (60 * 60 * 24);
                
                // 1. Tìm file bị sửa trong 15 ngày qua
                if ($days_ago <= 15 && $item !== 'scan.php') {
                    $modified_files[] = [
                        'path' => str_replace($root, '', $path),
                        'time' => date('Y-m-d H:i:s', $mtime)
                    ];
                }
                
                // 2. Tìm mã nghi vấn
                $content = file_get_contents($path);
                if (preg_match('/(base64_decode|eval|gzinflate|str_rot13|system|shell_exec|passthru)\s*\(/i', $content)) {
                    if (strpos($path, 'phpunit') === false && strpos($path, 'sebastian') === false && $item !== 'scan.php') {
                        $suspicious_files[] = [
                            'path' => str_replace($root, '', $path),
                            'reason' => 'Chứa hàm nguy hiểm (eval, base64_decode, ...)'
                        ];
                    }
                }
            }
        }
    }
}

scan_dir($root);

echo "--- 1. FILE BỊ SỬA TRONG 15 NGÀY QUA (Nghi ngờ nhất) ---\n";
if (empty($modified_files)) {
    echo "Không có file nào.\n";
} else {
    foreach ($modified_files as $f) {
        echo "[MODIFIED] {$f['path']} - lúc {$f['time']}\n";
    }
}

echo "\n--- 2. FILE CHỨA MÃ ĐỘC HẠI NGHI VẤN ---\n";
if (empty($suspicious_files)) {
    echo "Không tìm thấy.\n";
} else {
    foreach ($suspicious_files as $f) {
        echo "[SUSPICIOUS] {$f['path']} - {$f['reason']}\n";
    }
}
