#!/usr/bin/env bash
# Đẩy code lên hosting qua FTP, chỉ gửi file đã đổi từ lần đẩy trước (dùng git-ftp).
#   git len-host            đẩy các commit mới
#   git len-host xem        chỉ liệt kê file sẽ đổi, không gửi gì
#   git len-host goi        tạo file zip cho lần tải lên đầu tiên
#   git len-host lan-dau    ghi nhận hosting đang chạy đúng commit hiện tại (sau khi giải nén file zip)
#   git len-host cai-dat <máy-chủ-ftp> <tài-khoản> [thư-mục, mặc định public_html; dấu . nếu tài khoản vào thẳng đó]
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"
git config alias.len-host '!bash cong-cu/len-host.sh'
# curl kèm Git và Windows (Schannel) có thể bị ngắt khi đọc qua FTPS: ưu tiên bản chính thức ở ~/bin/curl-ftp
PATH="$HOME/bin/curl-ftp:$HOME/bin:$PATH"
loi() { echo "LỖI: $*" >&2; exit 1; }
composer() { if [ -f /c/php/composer.phar ]; then php /c/php/composer.phar "$@"; else command composer "$@"; fi; }
sach() { [ -z "$(git status --porcelain --untracked-files=no)" ] || loi "còn thay đổi chưa commit."; }
# Web thật cần xin quyền IT: phải tự gõ xác nhận mỗi lần, không có cờ bỏ qua
xac_nhan() {
    read -r -p "Sắp thay đổi WEB THẬT. Đã được IT đồng ý thì gõ DONG Y: " tl || true
    [ "${tl:-}" = "DONG Y" ] || loi "chưa xác nhận nên không gửi gì."
}
co_cau_hinh() {
    command -v git-ftp >/dev/null || loi "chưa cài git-ftp (https://github.com/git-ftp/git-ftp)."
    git config git-ftp.url >/dev/null || loi "chưa cài đặt. Chạy: git len-host cai-dat <máy-chủ-ftp> <tài-khoản>"
}
# Thư viện gửi lên không kèm công cụ test; xong thì cài lại đủ cho máy này
thu_vien_gon() { trap 'composer install --quiet --no-interaction' EXIT; composer install --no-dev --optimize-autoloader --quiet --no-interaction; }

case "${1:-day}" in
cai-dat)
    [ $# -ge 3 ] || loi "cần: git len-host cai-dat <máy-chủ-ftp> <tài-khoản> [thư-mục]"
    # ftpes: mã hóa mật khẩu và dữ liệu trên đường truyền
    thu_muc="${4:-public_html}"
    git config git-ftp.url "ftpes://$2/${thu_muc#.}"
    git config git-ftp.user "$3"
    echo "Đã lưu. Mật khẩu không được lưu, mỗi lần đẩy sẽ hỏi." ;;
goi)
    sach
    ra="$(cd .. && pwd -W 2>/dev/null || (cd .. && pwd))/pccc24-len-host.zip"
    thu_vien_gon
    git archive --format=zip -o "$ra" HEAD -- .htaccess app public composer.json composer.lock preload.php spark logo.png img m writable
    php -r '$z=new ZipArchive;$z->open($argv[1]);foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator("vendor",FilesystemIterator::SKIP_DOTS)) as $f)$z->addFile($f,strtr($f,"\\","/"));$z->close()||exit(1);' "$ra"
    echo "Đã tạo $ra ($(git rev-parse --short HEAD))" ;;
lan-dau) sach; co_cau_hinh; xac_nhan; git-ftp catchup -P ;;
xem)     sach; co_cau_hinh; git-ftp push -P --dry-run ;;
day)
    sach; co_cau_hinh; xac_nhan
    php vendor/bin/phpunit --no-progress || loi "test chưa đạt nên không đẩy."
    thu_vien_gon
    git-ftp push -P ;;
*) sed -n '2,7p' "$0"; exit 1 ;;
esac
