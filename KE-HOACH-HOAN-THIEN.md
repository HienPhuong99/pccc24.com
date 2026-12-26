# Kế hoạch hoàn thiện PCCC24

Lập ngày 26/12/2026 từ bản sao hosting `pccc24-20261226.zip`.
Nhánh làm việc: `hoan-thien/seo-bao-mat-giao-dien` (chỉ có trên máy, chưa push).

**Phạm vi đã chốt:** sửa lỗi giao diện nhưng giữ phong cách; chỉ sửa SEO kỹ thuật, không đổi chữ hiển thị; giữ CodeIgniter, được nâng phiên bản; commit từng phần.

## 1. Bảo mật

- [x] Chặn chèn mã (XSS) ở ô tìm kiếm, tham số `sorted`, ô tìm trong quản trị, tên ảnh.
- [x] Upload chỉ nhận JPG, PNG, GIF, WebP theo nội dung thật của file; chặn chạy PHP trong `uploads/`.
- [x] Xóa một mục không được xóa nhầm ảnh của mục khác.
- [x] Đưa `scan.php` ra khỏi thư mục công khai; chặn tải `error_log`, `.log`, `.sql`, `.zip`, file ẩn.
- [x] Đổi mã phiên khi đăng nhập, hủy mã phiên cũ, cookie chỉ gửi qua HTTPS.
- [x] Thoát ký tự khi in dữ liệu ra thuộc tính HTML và form quản trị.
- [x] Nâng CodeIgniter 4.4.3 (31 cảnh báo bảo mật) lên 4.7.7.

## 2. Lỗi chức năng

- [x] `/san-pham`, `/pages/<sai>`, `/pages/type/<sai>`, `/admin/users` trả lỗi 500.
- [x] Tiêu đề sản phẩm, tiêu đề trang, vị trí và loại danh mục trang nhập trong quản trị nhưng không được lưu.
- [x] Bộ lọc query trả 404 cho khách bấm từ quảng cáo Google (`gad_source`, `gbraid`, `srsltid`...).
- [x] Giá nhập có dấu chấm bị lưu thành số rất nhỏ.
- [x] Xóa danh mục hoặc loại trang còn dữ liệu làm hỏng trang con.
- [x] Chính sách và slider quá 20 mục không mở được trong quản trị.
- [x] Lỗi kiểm tra dữ liệu ở loại dịch vụ lại báo "Thành công".
- [x] `updated_at` không bao giờ đổi, nên ngày cập nhật bài viết luôn sai.
- [x] Bổ sung migration cho 6 cột mà mã dùng nhưng chưa có migration tạo.

## 3. SEO, AIO, AEO, GEO (kỹ thuật)

- [x] Trang không tồn tại phải trả mã 404 (hiện trả 200).
- [x] Tiêu đề riêng cho từng trang `/pages/*` và từng loại dịch vụ.
- [x] Canonical đúng cho trang 2 trở đi; trang tìm kiếm không cho lập chỉ mục.
- [x] Đổi tên sản phẩm hoặc bài viết thì URL cũ chuyển hướng 301.
- [x] Sitemap sinh từ dữ liệu thật thay cho file tĩnh cũ; một file `robots.txt` duy nhất.
- [x] Dữ liệu có cấu trúc: doanh nghiệp, website, đường dẫn, sản phẩm, dịch vụ, danh mục, bài viết.
- [x] Open Graph và Twitter cho mọi trang; `lang="vi"`; mỗi trang đúng một H1.
- [x] `llms.txt` sinh từ dữ liệu thật cho công cụ AI.
- [x] Dọn chuyển hướng trong `.htaccess`.

## 4. Giao diện, truy cập, tốc độ

- [x] Menu di động luôn có, không phụ thuộc loại thiết bị; thêm ô tìm kiếm vào menu.
- [x] Trang liên hệ và bảng rộng không tràn ngang trên điện thoại.
- [x] Bỏ nút giỏ hàng luôn báo lỗi; nút xem nhanh dẫn đúng trang.
- [x] Ảnh sản phẩm không bị méo; ảnh có `alt`, tải chậm khi cần.
- [x] Dùng được bằng bàn phím và trình đọc màn hình.
- [x] Không chặn hiển thị vì JS; bộ nhớ đệm dài cho CSS/JS có mã phiên bản.
- [x] Menu quản trị mở được trên điện thoại và máy tính bảng.

## 5. Kiểm thử

- [x] Test tự động trong mã nguồn (`tests/unit/SeoHelperTest.php`): hàm SEO và bộ lọc tham số quảng cáo. Chạy bằng `php vendor/bin/phpunit`.
- [x] Các lỗi còn lại ở mục 1 đến 3: kiểm tra bằng script trên bản chạy thử ở máy, không kèm trong mã nguồn.
- [x] Hai vòng rà soát độc lập: sửa 19 lỗi được xác nhận.
- [x] Trình duyệt thật: desktop, tablet, điện thoại; so với bản gốc.

## 6. Đưa lên hosting (làm theo thứ tự)

**Nên làm ngay, không cần chờ bản mới:** xóa `public/scan.php` trên máy chủ.

1. **Sao lưu** mã và cơ sở dữ liệu đang chạy.
2. Trong phpMyAdmin, chạy câu chỉ đọc sau. Kết quả phải có đủ 11 dòng:
   ```sql
   SELECT table_name FROM information_schema.columns
   WHERE table_schema = DATABASE() AND column_name = 'updated_at'
     AND table_name IN ('articles','categories','pages','page_types','photos','policies','products','services','settings','sliders','users');
   ```
   Thiếu bảng nào thì chạy cho bảng đó, trước khi tải mã lên: ``ALTER TABLE `ten_bang` ADD `updated_at` DATETIME NULL;``
3. **Đổi PHP trước:** trong cPanel, mục MultiPHP Manager, chuyển tên miền từ PHP 8.1 sang **PHP 8.3** (`ea-php83`), bật `intl`, `mbstring`, `mysqli`. Mở lại trang thật để chắc chắn vẫn chạy: mã cũ đã thử được trên PHP 8.3 nên trang không bị gián đoạn. Không nên chọn 8.2 vì bản này hết hạn vá bảo mật ngày 31/12/2026.
4. Chạy `git len-host goi`. Lệnh này tạo `pccc24-len-host.zip` cạnh thư mục dự án (khoảng 10 MB, có sẵn `vendor/`, không có `.env`, ảnh hay dữ liệu). Trong cPanel, File Manager, tải file zip vào `public_html` rồi **Extract** đè lên. `.env` và ảnh trong `public/uploads/` trên máy chủ được giữ nguyên.
5. `.htaccess` trong bản này đã ghi sẵn `ea-php83`. **Hosting không có PHP 8.3 thì phải sửa 2 chỗ `ea-php83`** ở cuối `.htaccess` thành bản đang chọn (ví dụ `ea-php84`, cũng đã thử đạt) trước khi tải lên, nếu không máy chủ có thể trả mã PHP ra dạng chữ.
6. **Xóa trên máy chủ** (tải đè không tự xóa): `public/scan.php`, `public/sitemap.xml`, `public/error_log`, `public/static/jquery-3.5.1.min.js`, `sitemap.xml` và `robots.txt` ở thư mục gốc. Còn `public/sitemap.xml` thì sitemap mới không hiện ra.
7. Mở thử trang chủ, một sản phẩm, một bài viết, `/san-pham`, `/sitemap.xml`, `/llms.txt`, đăng nhập quản trị (phải đăng nhập lại một lần), lưu thử một bài.
8. Trong Google Search Console, gửi lại `https://pccc24.com/sitemap.xml`.

**Nếu phải ở lại PHP 8.1**, chạy lần lượt trên máy trước bước 4. Lệnh đầu báo 2 xung đột là đúng dự kiến:

```bash
git revert --no-commit 1aafee0
git checkout --theirs app/Config/App.php
git add app/Config/App.php
git rm tests/unit/SeoHelperTest.php
git commit -m "Quay lại CodeIgniter 4.4.3"
composer install
```

Bỏ qua bước 3, và sửa 2 chỗ `ea-php83` trong `.htaccess` về `ea-php81`. Bản này còn 31 cảnh báo bảo mật của CodeIgniter cũ, nên chỉ dùng tạm.

### Các lần sau: đẩy code bằng một lệnh

**Chỉ dùng khi đã được IT đồng ý.** Lệnh bắt gõ xác nhận `DONG Y` mỗi lần, nếu không sẽ dừng.

Dùng [git-ftp](https://github.com/git-ftp/git-ftp): chỉ gửi file đã đổi từ lần đẩy trước, tự xóa file đã bỏ, không cần SSH.

Cài một lần, sau khi đã giải nén file zip ở bước 4:

1. Trong cPanel, FTP Accounts, tạo tài khoản FTP riêng chỉ vào được `public_html`. Với tài khoản này, thư mục trong lệnh dưới là dấu chấm `.`.
2. `git len-host cai-dat <máy-chủ-ftp> <tài-khoản> .` (dùng tài khoản chính của cPanel thì bỏ dấu chấm cuối).
3. `git len-host lan-dau` để ghi nhận hosting đang chạy đúng commit hiện tại.

Hằng ngày:

| Việc | Lệnh |
|---|---|
| Lưu thay đổi | `git add` rồi `git commit` |
| Xem trước file nào sẽ đổi | `git len-host xem` |
| Đẩy lên trang thật | `git len-host` |
| Quay lại bản trước | `git revert HEAD` rồi `git len-host` |

- Lệnh tự chạy test trước, test hỏng thì không đẩy. Còn thay đổi chưa commit cũng không đẩy.
- Mật khẩu FTP không được lưu, mỗi lần đẩy sẽ hỏi. Đường truyền có mã hóa; chứng chỉ máy chủ không hợp lệ thì lệnh dừng.
- `.env`, ảnh tải lên và cơ sở dữ liệu không bao giờ bị đụng tới. Có migration mới thì vẫn phải chạy riêng.
- Đổi thư viện (`composer.lock`) thì gửi lại cả `vendor/`, mất vài phút, nên làm lúc vắng khách.
- Máy mới: cần git-ftp trong `~/bin`, và chạy `bash cong-cu/len-host.sh` một lần để có lệnh `git len-host`.

## 7. Việc cần chủ trang quyết định

- [ ] Đổi mật khẩu quản trị và cơ sở dữ liệu: mã nguồn cũ có mật khẩu mẫu yếu trong `app/Database/Seeds/Admin.php`, và file `env` ở thư mục gốc có một mật khẩu trông như thật.
- [ ] Mã đo chuyển đổi Google Ads nằm ở **mọi** trang dịch vụ nên xem trang cũng tính là "liên hệ"; ngoài ra `gtag` chưa được nạp trong mã nguồn. Nên chuyển sang bấm gọi/Zalo qua Tag Manager.
- [ ] Link TikTok đang trỏ về trang chủ `tiktok.com`, cần link kênh thật.
- [ ] Viết mô tả riêng cho: Sản phẩm, Dịch vụ, Tin tức, Liên hệ, 3 loại dịch vụ, và khóa `site_description` (trang chủ) trong Cài đặt. Khi chưa có, trang tự ghép mô tả từ tên các mục đang hiển thị.
- [ ] Nhập giá cho sản phẩm bán lẻ: chỉ sản phẩm có giá mới có dữ liệu Product cho Google.
- [ ] Thêm phần hỏi đáp thật (giá nạp bình, thời gian thi công, hồ sơ nghiệm thu) ở trang dịch vụ: đây là phần giúp nhiều nhất cho AEO và GEO.
- [ ] Mô tả ảnh (`alt`) còn thiếu trong nội dung trang Giới thiệu, sửa trong trình soạn thảo.
- [ ] Màu chữ cam ở giá và chữ trắng trên nền đỏ chưa đạt độ tương phản khuyến nghị; giữ nguyên vì yêu cầu giữ phong cách.
