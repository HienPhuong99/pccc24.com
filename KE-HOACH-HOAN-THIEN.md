# Kế hoạch hoàn thiện PCCC24

Lập ngày 26/12/2026 từ bản sao hosting `pccc24-20261226.zip`.
Nhánh làm việc: `hoan-thien/seo-bao-mat-giao-dien` (chưa đưa lên web thật).

**Phạm vi đã chốt:** sửa lỗi giao diện nhưng giữ phong cách; chỉ sửa SEO kỹ thuật, không đổi chữ hiển thị; giữ CodeIgniter, được nâng phiên bản; commit từng phần.

## 0. Còn lại, làm tiếp từ đây (cập nhật 31/12/2026)

**Mã nguồn:** xong mục 1 đến 5, 8 và 9. Chưa có gì được đưa lên web thật.

**Cần chủ trang hoặc IT:**

- [ ] Xin quyền IT, rồi đưa lên hosting theo mục 6 (đủ 9 bước, đúng thứ tự).
- [ ] Xóa `public/scan.php` trên máy chủ. Việc này làm ngay được, không cần chờ bản mới.
- [ ] Đổi mật khẩu quản trị và cơ sở dữ liệu (mục 7).
- [ ] Sửa trình kích hoạt Zalo trong Tag Manager (mục 8, đề xuất 1): nút Zalo `0961599114` đang không được đo.
- [ ] Sau khi lên hosting: chạy `spark anh:webp` một lần, bật LiteSpeed Cache, gửi lại sitemap.
- [ ] Thử trên điện thoại thật: mọi kiểm tra di động tới giờ là giả lập.
- [ ] Các mục nội dung ở mục 7 (link TikTok, mô tả trang, giá, hỏi đáp) và ảnh "Hết hàng" ở mục 8.

**Người viết mã có thể làm tiếp:**

- [ ] Chữ link `http://pccc24.com` ở chân trang nên đổi thành chữ mô tả (Lighthouse SEO đang 92 vì mục này). Chưa đổi vì yêu cầu giữ nguyên chữ hiển thị.
- Giữ TinyMCE 5.10.9 trong quản trị, **đừng nâng lên bản 6**: đã thử 6.8.6, bài cũ không đổi chữ nhưng dán từ Word giữ nguyên định dạng thừa và mất danh sách, vì bản miễn phí từ 6 đã bỏ bộ lọc Word. Dòng 5 không còn bản vá miễn phí, nhưng chỉ quản trị viên đăng nhập mới dùng.

**Chạy lại dự án trên máy khác:** cần PHP 8.3 (`intl`, `mbstring`, `mysqli`, `gd` có WebP), MariaDB và một bản sao cơ sở dữ liệu. Chạy `composer install`, tự tạo `.env` (kho mã không chứa file này), rồi `php spark serve`. Sửa giao diện trong `src/` thì chạy `npm install` và `npx mix --production`. Ảnh trong `public/uploads/` cũng không nằm trong kho mã.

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
- [x] Tăng tốc và sửa giao diện di động trên dữ liệu thật: xem mục 8.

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
8. **Tạo ảnh WebP cho ảnh đang có** (một lần, khoảng 5 phút, thêm khoảng 140 MB). Trong cPanel, mở Terminal, hoặc Cron Jobs đặt chạy một lần rồi xóa, với lệnh:
   ```bash
   cd ~/public_html && /usr/local/bin/ea-php83 spark anh:webp
   ```
   Lệnh không đổi ảnh gốc và chạy lại bao nhiêu lần cũng được. Chưa chạy thì trang vẫn đúng, chỉ là còn dùng ảnh gốc nặng. Ảnh tải lên sau này tự có bản WebP. Muốn bỏ: xóa thư mục `public/uploads/_w`.
9. Trong Google Search Console, gửi lại `https://pccc24.com/sitemap.xml`.

**Đã đối chiếu 729 địa chỉ trong sitemap cũ** (trang và ảnh, dữ liệu 26/12/2026): không địa chỉ nào đang có nội dung mà bản mới làm mất. 91 địa chỉ đổi tên, trước đây báo lỗi hoặc trang trống, nay chuyển hướng về đúng trang. 229 địa chỉ của nội dung đã xóa từ trước trả mã 404; Google Search Console có thể báo các địa chỉ này, đó là bình thường.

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
- [ ] Sửa phần đo cú bấm Zalo cho Google Ads: xem mục 8, đề xuất 1.
- [ ] Link TikTok đang trỏ về trang chủ `tiktok.com`, cần link kênh thật.
- [x] Mô tả riêng cho trang Sản phẩm và Tin tức (chủ trang duyệt 31/12/2026).
- [ ] Viết mô tả riêng cho: Dịch vụ, Liên hệ, 3 loại dịch vụ, và khóa `site_description` (trang chủ) trong Cài đặt. Khi chưa có, trang tự ghép mô tả từ tên các mục đang hiển thị.
- [ ] Nhập giá cho sản phẩm bán lẻ: chỉ sản phẩm có giá mới có dữ liệu Product cho Google.
- [ ] Thêm phần hỏi đáp thật (giá nạp bình, thời gian thi công, hồ sơ nghiệm thu) ở trang dịch vụ: đây là phần giúp nhiều nhất cho AEO và GEO.
- [ ] Mô tả ảnh (`alt`) còn thiếu trong nội dung trang Giới thiệu, sửa trong trình soạn thảo.
- [ ] Màu chữ cam ở giá và chữ trắng trên nền đỏ chưa đạt độ tương phản khuyến nghị; giữ nguyên vì yêu cầu giữ phong cách.

- [ ] Sửa 9 link hoặc ảnh hỏng còn lại trong nội dung (bảng dưới), vào quản trị sửa từng bài. Quét từ bản sao dữ liệu 26/12/2026, chỉ gồm link nội bộ. Bốn ảnh sản phẩm 583, 586, 588, 683 vẫn còn trên hosting, chỉ sai thư mục: `.htaccess` đã tự chuyển về đúng chỗ, không cần sửa bài.

| Trang chứa | Link hoặc ảnh hỏng |
|---|---|
| Sản phẩm 402 | `/san-pham/bao-tay-cao-su/566`, `/tieu-chuan-va-luat-pccc/su-dung-bao-quan-binh-chua-chay-mot-cach-an-toan/56` |
| Sản phẩm 479 | Địa chỉ `http://localhost:8080/...`, khách không mở được |
| Sản phẩm 588 | `/dich-vu/thay-the-bao-tri-sua-chua-binh-chua-chay/5` |
| Sản phẩm 607 | `/tin-tuc/cung-cap-thiet-bi-phong-chay-chua-chay/72`, `/tin-tuc/lap-binh-chua-chay-tren-xe-o-to-dung-cach/99` |
| Tin tức 83 và 166 | `/san-pham/binh-bot-chua-chay-abc` |
| Tin tức 134 | `/dich-vu/mua-binh-chua-chay-va-nap-binh-chua-chay-tai-lai-thieu/29` |
| Tin tức 171 | Một ảnh có địa chỉ là đoạn văn, bắt đầu bằng "Nhà xưởng linh kiện điện tử..." |

## 8. Tốc độ, di động và quảng cáo (đo trên dữ liệu thật)

### Kết quả đo

Lighthouse 13.9.1, giả lập điện thoại mạng 4G chậm, trên máy, mỗi trang đo 3 lần lấy số giữa. Đã chặn thẻ Google để không làm bẩn số liệu quảng cáo, nên điểm trên trang thật sẽ thấp hơn một chút.

| Trang | Điểm trước | Điểm sau | Ảnh/chữ lớn nhất hiện sau | Dung lượng |
|---|---|---|---|---|
| Trang chủ | 74 | 98 | 13,8 s → 2,1 s | 8.016 → 602 KB |
| Sản phẩm | 76 | 100 | 6,8 s → 1,1 s | 5.445 → 351 KB |
| Danh mục Bình chữa cháy | 86 | 100 | 4,0 s → 1,1 s | 5.239 → 311 KB |
| Chi tiết sản phẩm 402 | 96 | 100 | 2,6 s → 1,5 s | 907 → 195 KB |
| Tin tức | 85 | 99 | 4,2 s → 2,0 s | 3.634 → 653 KB |
| Bài viết 142 | 89 | 100 | 1,6 s → 0,9 s | 3.129 → 234 KB |
| Dịch vụ | 84 | 99 | 4,5 s → 2,2 s | 9.039 → 643 KB |

### Đã làm

- [x] Ảnh WebP nhiều cỡ, trình duyệt tự chọn cỡ vừa màn hình. Địa chỉ ảnh gốc, ảnh chia sẻ và dữ liệu cho Google giữ nguyên. So với ảnh gốc: độ giống trung bình 0,99 trên 1.
- [x] Mọi ảnh, kể cả trong bài viết, có sẵn chiều rộng và cao nên trang không nhảy khi đang tải.
- [x] JavaScript trang khách từ 89 KB còn 17 KB (đã nén): bỏ React và axios, hình thức giữ nguyên.
- [x] Phông Roboto đặt ngay trên máy chủ, 4 biểu tượng vẽ thẳng thay cho cả bộ phông biểu tượng.
- [x] Bản đồ chỉ tải khi khách cuộn gần tới. Bấm Quay lại thì trang cũ hiện ngay.
- [x] Bấm quảng cáo có thêm tham số theo dõi lạ không còn ra trang 404; Google Tag Assistant dùng được.
- [x] Số điện thoại công ty trong bài viết và sản phẩm bấm gọi được. Link Zalo và email trong hộp hỗ trợ hết sai.
- [x] Tìm "bình co2", "bình 4kg" ra đúng sản phẩm (trước đây trống).
- [x] Di động: tên sản phẩm hiện 3 dòng để thấy dung tích, cả hàng menu bấm được, hộp hỗ trợ không tràn khi xoay ngang, ảnh phóng to hết bề ngang, trang Giới thiệu hết bị ép cột.
- [x] Nút gọi ở góc phải đầu trang trên di động, lấy số "Hỗ trợ bán hàng" trong Cài đặt. Trong Tag Manager, trình kích hoạt `tel:` tự bắt được nút này; muốn đếm riêng thì dùng bộ chọn CSS `.call-top`.
- [x] Trang không còn tràn ngang ở màn rộng 890-1023px (điện thoại lớn xoay ngang).

### Đề xuất tiếp, xếp theo lợi ích

Chưa làm vì cần chủ trang, IT hoặc người chạy quảng cáo quyết định.

1. **Sửa một trình kích hoạt Zalo trong Tag Manager. Không tạo thêm thẻ.** Kiểm tra bản công khai số 5 của `GTM-W8N3QQH4` ngày 31/12/2026: thẻ Google Ads và GA4 cho cú bấm gọi và Zalo đã có sẵn, tạo thêm sẽ đếm hai lần.
   - Nút Zalo `0961599114` trên web đang không được đo, vì trình kích hoạt theo dõi số `0971707114` không còn trên web. Vào Triggers, sửa bộ chọn CSS sang `0961599114` ở cả hai chỗ, thử bằng Preview rồi Submit. Bộ chọn đúng: `a[href*="zalo.me/0961599114"], a[href*="zalo.me/0961599114"] *`
   - Tên sự kiện GA4 của nút này đang là `nut_zalo_0886322114`, nên đổi cho khớp số.
   - Thẻ đo cú gọi bắt mọi link `tel:`. Web thật hiện không có link `tel:` ở trang chủ và Liên hệ; bản mới có, nên số cuộc gọi ghi nhận sẽ tăng sau khi đưa lên. Báo trước cho người chạy quảng cáo.
   - Đoạn mã chuyển đổi trong `app/Views/services/show.php` không ghi gì vì `gtag` không có trên trang. Nên xóa: nếu sau này `gtag` được nạp, mỗi lượt xem trang dịch vụ sẽ bị tính là một liên hệ.
2. **Bật LiteSpeed Cache cho khách chưa đăng nhập**, giữ khoảng 5 phút. Máy chủ thật đang chạy LiteSpeed nên không cần đổi hosting. Phải loại trừ `/admin`, và nên để IT bật.
3. **Thay ảnh sản phẩm in chữ "Hết hàng"** nếu hàng đã về, hoặc xếp các sản phẩm đó xuống cuối. Tìm "bình" hiện ra toàn ảnh này trước.
4. **Rà lại số thẻ trong Tag Manager.** Sau khi tối ưu, thẻ quảng cáo là phần nặng còn lại; bỏ thẻ không còn dùng thì nhanh hơn mà không mất số liệu.
5. **Viết mô tả ảnh (`alt`)** cho ảnh trong bài: giúp Google Hình ảnh, không ảnh hưởng tốc độ.

## 9. Hiệu ứng (31/12/2026)

Tất cả nằm trong `src/css/motion.css` và một đoạn cuối `src/js/app.js`, không thêm thư viện. Muốn bỏ hết: xóa dòng `@import './motion.css'` trong `src/css/app.css` và đoạn "Cuộn tới đâu hiện tới đó" trong `app.js`, rồi build lại.

- [x] Cuộn tới đâu hiện tới đó, các thẻ hiện lần lượt. Chỉ áp dụng cho phần nằm dưới màn hình lúc mở trang, nên không làm chậm nội dung đầu trang; tắt JavaScript thì mọi thứ vẫn hiện.
- [x] Thẻ sản phẩm nhấc lên, đổ bóng, ảnh phóng nhẹ; trước đây chỉ mờ đi.
- [x] Nút tiêu đề mục loang màu từ con trỏ: mã JS có sẵn từ đầu nhưng thiếu CSS nên chưa bao giờ chạy.
- [x] Menu di động trượt vào và ra, mũi tên xoay; menu thả xuống, hộp xem nhanh, ảnh phóng to, hộp sắp xếp mở ra êm.
- [x] Nút gọi trên di động rung nhẹ hai lần khi mở trang. Chạm vào thẻ hay nút có phản hồi ngay.
- [x] Chuyển trang mờ dần, thanh tiến độ đọc bài, đầu trang di động đổ bóng khi cuộn (trình duyệt cũ tự bỏ qua).
- [x] Banner trang chủ chuyển ảnh mờ dần, vuốt tay vẫn trượt; nút xem nhanh nhấp nháy khi đang tải; biểu tượng cam kết phóng nhẹ khi rê chuột.
- [x] Máy bật "giảm chuyển động" thì tắt hết, kể cả băng chuyền tự chạy.
- [x] Ảnh trong bài viết, dịch vụ hiện dần khi cuộn; bấm vào để xem lớn, tiện đọc bảng và bản vẽ trên điện thoại.
- [x] Link gọi trong bài có dấu cách thừa (`tel:%200982...`, 30 link) tự sửa khi hiển thị, nên bấm gọi và đo chuyển đổi đều đúng số. Ảnh xem lớn mở được bằng bàn phím.
- [x] Đo lại sau khi thêm hiệu ứng: Trang chủ 98, Danh mục 100, Tin tức 99, Dịch vụ 99, Bài viết 142 và Dịch vụ 8 đều 100, bằng lúc trước. Xê dịch trang chủ trên di động (có từ trước) từ 0,051 còn 0.
- [x] Rà soát độc lập và sửa 9 lỗi hiệu ứng. Đã thử Chromium, WebKit và Firefox.
- [x] Bản xem thử tĩnh cho GitHub Pages ở nhánh `gh-pages`: https://hienphuong99.github.io/pccc24.com/ (không tìm kiếm, sắp xếp, quản trị; đã chặn lập chỉ mục và bỏ thẻ quảng cáo).
