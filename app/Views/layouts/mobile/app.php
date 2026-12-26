<!doctype html>
<html>

<head>
    <title><?= $this->renderSection('page_title', true) ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <link href="<?= mix('/css/app.css'); ?>" rel="stylesheet">
    <script src="<?= mix('/js/app.js') ?>"></script>
    <link href='/static/boxicons/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <header class="header py-2">
        <div class="main-container md:flex xs-s:grid gap-2 justify-between">
            <div class="logo lg:w-1/2 md:w-1/3">
                <a>
                    <img src="/images/logo.png" class="h-12 w-auto" />
                </a>
            </div>
            <div class="lg:w-1/2 md:w-2/3">
                <div class="flex justify-between">
                    <div class="grid gap-0">
                        <span class="text-sm text-gray-600">Hỗ trợ bán hàng</span>
                        <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">0886 246 114</span>
                    </div>
                    <div class="grid gap-0">
                        <span class="text-sm text-gray-600">Hỗ trợ kỹ thuật</span>
                        <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">02866566422</span>
                    </div>
                    <div class="grid gap-0">
                        <span class="text-sm text-gray-600">Email báo giá</span>
                        <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">pcccquangphat@gmail.com</span>
                    </div>
                </div>
                <div class="grid gap-0">
                    <span class="text-lg text-gray-800">Công Ty Phòng Cháy Chữa Cháy Quang Phát</span>
                    <span class="text-sm text-gray-600">262 Quốc lộ 1A, P. Tam Bình, Q. Thủ Đức, Tp. HCM</span>
                </div>
            </div>
        </div>
        <div class="main-container main-menu">
            <ul class="flex gap-2">
                <li>
                    <a href="<?= route_to('home') ?>">
                        <i class='bx bx-home'></i>
                    </a>
                </li>
                <li>
                    <a>Sản phẩm - Thiết bị PCCC</a>
                </li>
                <li>
                    <a>Nạp bình chữa cháy</a>
                </li>
                <li>
                    <a>Dịch vụ phòng cháy chữa cháy</a>
                </li>
                <li>
                    <a>Thông tin</a>
                </li>
                <li>
                    <a>Liên hệ</a>
                </li>
            </ul>
        </div>
    </header>
    <main>
        <div class="main-container">
            <?= $this->renderSection('content') ?>
        </div>
    </main>
    <footer>

    </footer>
</body>

</html>