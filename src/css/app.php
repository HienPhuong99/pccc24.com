<!doctype html>
<html>

<head>
    <!-- Thêm đoạn này -->

    <!-- Google Tag Manager -->
    <script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-W8N3QQH4');
    </script>
    <!-- End Google Tag Manager -->

    <link rel="canonical" href="<?= current_url() ?>" />

    <title><?= $this->renderSection('page_title', true) ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <?= $this->renderSection('seo') ?>
    <link href="<?= mix('/css/app.css'); ?>" rel="stylesheet">
    <script>
    let baseUrl = "<?= base_url() ?>";
    </script>
    <script src="/static/jquery-3.5.1.min.js"></script>
    <script src="<?= mix('/js/app.js') ?>"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <meta name="robots" content="index, follow">
    <meta content="1 days" name="revisit-after">
    <meta name="Generator" content="pccc24.com - Copyright 2014 All rights reserved.">
    <meta content="global" name="distribution">
    <meta content="general" name="rating">
    <meta vary="User-Agent">
    <meta name="alexaVerifyID" content="gfDCNcxrlxY22w9IaZq_gIeQWfY" />
    <meta name="p:domain_verify" content="1be6a5ac20b5f99c50601336f6ff3e0b" />
    <meta name="google-site-verification" content="DFUY66hgtVSZZHbrc4vb9i3MsYDxr7il03r_FTlqAAU" />
    <meta name="author" content="PCCC24" />

    <style>
    /* Bỏ qua mọi file CSS, ép thẳng màu bảng thành f8fafc */
    table, table tbody, table tr, table th, table td, table p, table span, table div, table strong, table b {
        background: transparent !important;
        background-color: transparent !important;
    }
    </style>

</head>

<body class="bg-slate-50">

    <!-- Google Tag Manager (noscript) -->

    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W8N3QQH4" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>

    <!-- End Google Tag Manager (noscript) -->

    <header class="header pt-2">
        <div class="container-fluid mx-auto">
            <div class="lg-g:flex xs-s:flex-wrap w-full justify-between">
                <div class="logo lg-g:w-2/5 xs-s:w-full flex lg-g:justify-start xs-s:justify-center">
                    <div class="w-full flex">
                        <button class="show-menu navbar-toggler collapsed lg-g:hidden min-w-[40px]">
                            <svg width="20" height="14" viewBox="0 0 20 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="20" height="2" fill="#00447C"></rect>
                                <rect y="6" width="20" height="2" fill="#00447C"></rect>
                                <rect y="12" width="20" height="2" fill="#00447C"></rect>
                            </svg>
                        </button>
                        <a href="/" class="w-full flex lg-g:justify-start xs-s:justify-center items-center">
                            <img src="<?= getSettingKey('logo') ?>" alt="Logo" />
                        </a>
                    </div>
                </div>
                <div class="lg-g:w-3/5 lg-g:block xs-s:hidden">
                    <div class="flex justify-between gap-2">
                        <div class="grid gap-0">
                            <span class="text-sm text-gray-600">Hỗ trợ bán hàng</span>
                            <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                                <?= getSettingKey('phone_sale') ?>
                            </span>
                        </div>
                        <div class="grid gap-0">
                            <span class="text-sm text-gray-600">Hỗ trợ kỹ thuật</span>
                            <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                                <?= getSettingKey('phone_technique') ?>
                            </span>
                        </div>
                        <div class="grid gap-0">
                            <span class="text-sm text-gray-600">Email báo giá</span>
                            <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                                <?= getSettingKey('email') ?>
                            </span>
                        </div>
                    </div>
                    <div class="grid gap-0">
                        <span class="text-lg text-gray-800"><?= getSettingKey('company') ?></span>
                        <span class="text-sm text-gray-600"><?= getSettingKey('address') ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-red-pccc">
            <div class="container-fluid mx-auto lg-g:block xs-s:hidden">
                <div class="text-white flex gap-2 justify-between h-full">
                    <div class="flex items-center">
                        <div class="bg-rose-600 p-3 text-white flex items-center gap-1 relative has-dropdown">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="uppercase">
                                Danh mục sản phẩm
                            </span>
                            <ul
                                class="dropdown-menu dropdown-menu-hide absolute shadow rounded bg-white text-slate-700">
                                <?php foreach (getInitCategory() as $ct_root) : ?>
                                <li class="dropdown-submenu nav-item-lv2">
                                    <a class="af1" href="<?= url_to('categories.show', $ct_root->slug) ?>">
                                        <span><?= $ct_root->name ?></span>
                                        <?php if (count($ct_root->childrens) > 0) : ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                        </svg>
                                        <?php endif ?>
                                    </a>
                                    <?php if (count($ct_root->childrens) > 0) : ?>
                                    <ul
                                        class="dropdown-menu dropdown-menu-hide bg-white shadow rounded border-2 border-orange-400">
                                        <?php foreach ($ct_root->childrens as $ct_child) : ?>

                                        <li><a class="af2"
                                                href="<?= url_to('categories.show', $ct_child->slug) ?>"><?= $ct_child->name ?></a>
                                        </li>
                                        <?php endforeach ?>
                                    </ul>
                                    <?php endif ?>
                                </li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                        <ul class="flex main-menu whitespace-nowrap">
                            <?php foreach (serviceType() as $serviceType) : ?>
                            <li>
                                <a href="<?= url_to("services.category", $serviceType->slug) ?>">
                                    <?= $serviceType->name ?>
                                </a>
                            </li>
                            <?php endforeach ?>
                            <li>
                                <a href="<?= url_to("articles.index") ?>">Tin tức</a>
                            </li>
                                <!-- Thêm với chúng tôi  -->
                            <li>
                                <a href="https://pccc24.com/tin-tuc/cong-ty-pccc-co-giay-xac-nhan-du-dieu-kien-kinh-doanh/122">Về chúng tôi</a>
                            </li>
                        </ul>
                    </div>
                    <form action="<?= url_to("products.search") ?>"
                        class="h-[46px] flex items-center px-2 py-1 w-[220px]">
                        <div class="relative text-gray-500 rounded h-full w-full">
                            <input type="text" name="q" placeholder="Tìm kiếm"
                                class="form-control pl-2 text-search  h-full w-full rounded" />
                            <button
                                class="absolute top-0 right-0 w-9 h-full text-xl text-gray-500 flex items-center justify-center">
                                <i class='bx bx-search'></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </header>
    <main class="pb-5">
        <div class="w-full">
            <?= $this->renderSection('slider') ?>
        </div>
        <div class="container-fluid mx-auto">
            <div class="w-full">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </main>
    <footer class="bg-slate-100 pt-4 pb-4">
        <div class="container-fluid mx-auto">
            <div class="footer-link grid md:grid-cols-4 sm-m:grid-cols-2 justify-between gap-5 mb-6 border-b pb-6">
                <?php foreach (getInitFooter() as $footerType) : ?>
                <div class="item-footer">
                    <p class="font-medium text-xl text-gray-500 mb-2"><?= $footerType->name ?></p>
                    <ul>
                        <?php foreach ($footerType->pages as $page) : ?>
                        <li class="mb-2">
                            <a class=" text-gray-500 hover:text-gray-700"
                                href="<?= $page->url ?? "/pages/" . $page->slug ?>"
                                title="<?= $page->name ?>"><?= $page->name ?></a>
                        </li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <?php endforeach ?>
                <div class="item-footer">
                    <div class="footer-social flex justify-between">
                        <div class="social">
                            <p class="font-medium text-xl text-gray-500">Follow us</p>
                            <a target="_blank" href="<?= getSettingKey('facebook') ?>" title="Follow us on facebook"
                                class=" text-[36px] text-gray-400 hover:text-gray-600">
                                <i class='bx bxl-facebook-circle'></i>
                                <span style="font-size: 0px;">Facebook</span>
                            </a>

                            <a target="_blank" href="<?= getSettingKey('twitter') ?>" title="Follow us on twitter"
                                class=" text-[36px] text-gray-400 hover:text-gray-600">
                                <i class='bx bxl-twitter'></i>
                                <span style="font-size: 0px;">Twitter</span>
                            </a>

                            <a target="_blank" href="<?= getSettingKey('youtube') ?>" title="Follow us on Youtube"
                                class=" text-[36px] text-gray-400 hover:text-gray-600">
                                <i class='bx bxl-youtube'></i>
                                <span style="font-size: 0px;">Youtube</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-footer text-center pb-3 text-gray-600">
                <b class="text-lg text-gray-800"><?= getSettingKey('company') ?></b>
                <p>Địa chỉ: <span class="adr"><?= getSettingKey('address') ?></span></p>
                <p>Điện thoại: <span class="tel"><?= getSettingKey('phone') ?></span> |
                    Email: <span class="email"><?= getSettingKey('email') ?></span> |
                    Website: <a class="url fn" href="http://pccc24.com">http://pccc24.com</a></p>
                <p>GPKD: <span class="tel"><?= getSettingKey('gpkd') ?></span></p>

            </div>
        </div>
    </footer>
    <div id="preview-box" class="hidden fixed inset-0 z-50">
        <div class="preview-box-content shadow rounded bg-white relative z-50" id="ProductPreviewApp">
        </div>
        <div onclick="closePreview()" class="fixed inset-0 bg-black opacity-25 z-10"></div>
    </div>
    <?php if (checkMobileAgent()) : ?>
    <div></div>
    <div class="menu-mobile hidden fixed inset-0 z-50">
        <div class="bg-white w-64 h-full overflow-auto relative z-30">

            <div class="p-2">
                <a href="/">
                    <img src="<?= getSettingKey('logo') ?>" alt="Logo" />
                </a>
            </div>
            <ul class="w-64 mt-1">

                <li class="px-2 py-1.5 border-b">
                    <div class="flex items-center justify-between" id="toggle-menu-ct-mobile">
                        <span class="text-base font-medium">Sản phẩm</span>
                        <span class="show-more-ct-mobile">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </div>
                    <ul class="menu-ct-mobile mt-1.5 pl-2 hidden">
                        <?php foreach (getInitCategory() as $ct_root) : ?>
                        <li class="ct-1 py-1.5 li-parent">
                            <div class="flex justify-between items-center">
                                <a href="<?= url_to('categories.show',  $ct_root->slug) ?>">
                                    <span><?= $ct_root->name ?></span>

                                </a>
                                <?php if (count($ct_root->childrens) > 0) : ?>
                                <span class="show-ct-child-mobile">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                                <?php endif ?>
                            </div>

                            <?php if (count($ct_root->childrens) > 0) : ?>
                            <ul class="hidden pl-2 mt-1.5">
                                <?php foreach ($ct_root->childrens as $ct_child) : ?>

                                <li class="py-1.5">
                                    <a class="text-slate-500" href="<?= url_to('categories.show',  $ct_child->slug) ?>">
                                        <?= $ct_child->name ?>
                                    </a>
                                </li>
                                <?php endforeach ?>
                            </ul>
                            <?php endif ?>
                        </li>
                        <?php endforeach ?>
                    </ul>
                </li>
                <?php foreach (serviceType() as $serviceType) : ?>
                <li class="px-2 py-1.5 border-b">

                    <a class="text-base font-medium" href="<?= url_to("services.category", $serviceType->slug) ?>">
                        <?= $serviceType->name ?>
                    </a>
                </li>
                <?php endforeach ?>
                <li class="px-2 py-1.5 border-b">
                    <a class="text-base font-medium" href="<?= url_to('articles.index') ?>">Tin tức</a>
                </li>
                <li class="px-2 py-1.5 border-b">
                    <a class="text-base font-medium" href="<?= url_to('contacts') ?>">Liên hệ</a>
                </li>
            </ul>
            <div class="grid gap-2 mb-4 mt-2 p-2">
                <p>
                    <span class="text-gray-500">Địa chỉ: </span>
                    <span><?= getSettingKey('address') ?></span>
                </p>
                <p>
                    <span class="text-gray-500">Điện thoại:</span>
                    <span><?= getSettingKey('phone') ?></span>
                </p>
                <p>
                    <span class="text-gray-500">Hỗ trợ bán hàng:</span>
                    <span class="">
                        <?= getSettingKey('phone_sale') ?>
                    </span>
                </p>
                <p>
                    <span class="text-gray-500">Hỗ trợ kỹ thuật:</span>
                    <span class="">
                        <?= getSettingKey('phone_technique') ?>
                    </span>
                </p>

                <p>
                    <span class="text-gray-500">Email: </span>
                    <span><?= getSettingKey('email') ?></span>
                </p>
            </div>
        </div>
        <div onclick="closeMenu()" class="fixed inset-0 bg-black opacity-25 z-10"></div>
    </div>
    <?php else : ?>

    <?php endif ?>

    <?= $this->include('layouts/support') ?>
</body>

</html>