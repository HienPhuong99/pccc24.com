<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

    <title><?= $this->renderSection('page_title', true) ?><?= isset($pager) && $pager->getCurrentPage() > 1 ? ' - Trang ' . $pager->getCurrentPage() : '' ?></title>
    <?php $canonicalUrl ??= canonicalUrl($pager ?? null) ?>
    <?php if ($canonicalUrl) : ?>
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
    <?php endif ?>
    <meta name="robots" content="<?= esc($metaRobots ?? 'index, follow') ?>">
    <meta property="og:site_name" content="PCCC24">
    <meta property="og:locale" content="vi_VN">
    <?= $this->renderSection('seo') ?>
    <?= siteLd() ?>
    <link rel="icon" href="/favicon.ico">
    <link rel="preload" href="/static/fonts/roboto-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/static/fonts/roboto-vietnamese.woff2" as="font" type="font/woff2" crossorigin>
    <link href="<?= mix('/css/app.css'); ?>" rel="stylesheet">
    <script>
    let baseUrl = "<?= base_url() ?>";
    </script>
    <script src="/static/jquery-3.7.1.min.js" defer></script>
    <script src="<?= mix('/js/app.js') ?>" defer></script>

    <meta name="p:domain_verify" content="1be6a5ac20b5f99c50601336f6ff3e0b" />
    <meta name="google-site-verification" content="DFUY66hgtVSZZHbrc4vb9i3MsYDxr7il03r_FTlqAAU" />
    <meta name="author" content="PCCC24" />

</head>

<body class="bg-slate-50">

    <!-- Google Tag Manager (noscript) -->

    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W8N3QQH4" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>

    <!-- End Google Tag Manager (noscript) -->

    <header class="header pt-2">
        <div class="container-fluid mx-auto">
            <div class="lg-g:flex xs-s:flex-wrap w-full justify-between">
                <div class="logo lg-g:w-2/5 xs-s:w-full flex lg-g:justify-start xs-s:justify-center items-center" style="position: relative; min-height: 50px;">
                    <button type="button" class="show-menu navbar-toggler collapsed lg-g:hidden" aria-label="Mở menu" aria-controls="menu-mobile" aria-expanded="false" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; z-index: 50; display: flex; align-items: center; justify-content: center; background: transparent; border: none; padding: 0; cursor: pointer;">
                        <svg width="20" height="14" viewBox="0 0 20 14" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect width="20" height="2" fill="#00447C"></rect>
                            <rect y="6" width="20" height="2" fill="#00447C"></rect>
                            <rect y="12" width="20" height="2" fill="#00447C"></rect>
                        </svg>
                    </button>
                    <a href="/" class="flex items-center">
                        <img <?= imageAttrs(getSettingKey('logo'), '(min-width: 890px) 200px, 80px') ?> alt="<?= getSettingKey('company') ?>" class="logo-desktop" />
                    </a>
                    <?php if (preg_match('/\+?\d[\d. ]{6,}\d/', getSettingKey('phone_sale'), $hotline)) : ?>
                    <a href="tel:<?= preg_replace('/[^\d+]/', '', $hotline[0]) ?>" aria-label="Gọi <?= $hotline[0] ?>" class="call-top lg-g:hidden absolute right-[11px] top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center text-[#00447C]">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </a>
                    <?php endif ?>
                </div>
                <div class="lg-g:w-3/5 lg-g:block xs-s:hidden">
                    <div class="flex justify-between gap-2">
                        <div class="grid gap-0">
                            <span class="text-sm text-gray-600">Hỗ trợ bán hàng</span>
                            <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                                <?= phoneLinks(getSettingKey('phone_sale')) ?>
                            </span>
                        </div>
                        <div class="grid gap-0">
                            <span class="text-sm text-gray-600">Hỗ trợ kỹ thuật</span>
                            <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                                <?= phoneLinks(getSettingKey('phone_technique')) ?>
                            </span>
                        </div>
                        <div class="grid gap-0">
                            <span class="text-sm text-gray-600">Email báo giá</span>
                            <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                                <?= emailLink(getSettingKey('email')) ?>
                            </span>
                        </div>
                    </div>
                    <div class="grid gap-0">
                        <span class="text-lg text-gray-800"><?= getSettingKey('company') ?></span>
                        <span class="text-sm text-gray-600"><?= getSettingKey('address', false) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-red-pccc">
            <div class="container-fluid mx-auto lg-g:block xs-s:hidden">
                <div class="text-white flex gap-2 justify-between h-full">
                    <div class="flex items-center">
                        <div class="bg-rose-600 p-3 text-white flex items-center gap-1 relative has-dropdown">
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            <a class="uppercase" href="<?= url_to('products.index') ?>">
                                Danh mục sản phẩm
                            </a>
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
                            <li>
                                <a href="<?= url_to('pages.show', 'gioi-thieu') ?>">Về chúng tôi</a>
                            </li>
                        </ul>
                    </div>
                    <form action="<?= url_to("products.search") ?>" role="search"
                        class="h-[46px] flex items-center px-2 py-1 w-[220px]">
                        <div class="relative text-gray-500 rounded h-full w-full">
                            <input type="search" name="q" placeholder="Tìm kiếm" aria-label="Tìm kiếm sản phẩm"
                                class="form-control pl-2 text-search  h-full w-full rounded" />
                            <button aria-label="Tìm kiếm"
                                class="absolute top-0 right-0 w-9 h-full text-xl text-gray-500 flex items-center justify-center">
                                <?= icon('search') ?>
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
                                href="<?= esc(!empty($page->url) ? $page->url : "/pages/" . $page->slug) ?>"><?= $page->name ?></a>
                        </li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <?php endforeach ?>
                <div class="item-footer">
                    <div class="footer-social">
                        <div class="social">
                            <p class="font-medium text-xl text-gray-500 mb-2">Follow us</p>
                            <div class="flex gap-2 mb-2">
                                <a target="_blank" rel="noopener" href="<?= esc(getSettingKey('facebook')) ?>" title="Follow us on facebook"
                                    style="display:inline-block;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#1877F2"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"/></svg>
                                </a>

                                <a target="_blank" rel="noopener" href="<?= esc(getSettingKey('tiktok')) ?>" title="Follow us on TikTok"
                                    style="display:inline-block;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#010101"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V9.48a8.27 8.27 0 0 0 4.85 1.56V7.64a4.83 4.83 0 0 1-1.09-.95z"/></svg>
                                </a>

                                <a target="_blank" rel="noopener" href="<?= esc(getSettingKey('youtube')) ?>" title="Follow us on Youtube"
                                    style="display:inline-block;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#FF0000"><path d="M21.58 7.19a2.51 2.51 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42A2.51 2.51 0 0 0 2.42 7.19 26.38 26.38 0 0 0 2 12a26.38 26.38 0 0 0 .42 4.81 2.51 2.51 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42a2.51 2.51 0 0 0 1.77-1.77A26.38 26.38 0 0 0 22 12a26.38 26.38 0 0 0-.42-4.81zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>
                                </a>
                            </div>
                            <p class="font-medium text-xl text-gray-500 mb-1">
                                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="display:inline-block; vertical-align: -2px; margin-right: 4px;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg> -->
                                Bản đồ
                            </p>
                            <div style="border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
                                <iframe title="Bản đồ"
                                    data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4902.871758792556!2d106.7338033114599!3d10.871174557392548!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317527bcfca46939%3A0x108ef6acd59f3328!2zQ8O0bmcgdHkgUENDQyBIb8OgbmcgUXXDom4gUGjDoXQ!5e1!3m2!1svi!2s!4v1784104195084!5m2!1svi!2s"
                                    width="100%"
                                    height="150"
                                    style="border:0; display:block;"
                                    allowfullscreen=""
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                                <noscript><iframe title="Bản đồ" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4902.871758792556!2d106.7338033114599!3d10.871174557392548!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317527bcfca46939%3A0x108ef6acd59f3328!2zQ8O0bmcgdHkgUENDQyBIb8OgbmcgUXXDom4gUGjDoXQ!5e1!3m2!1svi!2s!4v1784104195084!5m2!1svi!2s" width="100%" height="150" loading="lazy" style="border:0"></iframe></noscript>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-footer text-center pb-3 text-gray-600">
                <b class="text-lg text-gray-800"><?= getSettingKey('company') ?></b>
                <div>Văn phòng đại diện: <span class="adr"><?= getSettingKey('address', false) ?></span></div>
                <p>Điện thoại: <span class="tel"><?= phoneLinks(getSettingKey('phone')) ?></span> |
                    Email: <span class="email"><?= emailLink(getSettingKey('email')) ?></span> |
                    Website: <a class="url fn" href="https://pccc24.com">http://pccc24.com</a></p>
                <p>GPKD: <span class="tel"><?= getSettingKey('gpkd') ?></span></p>

            </div>
        </div>
    </footer>
    <div id="preview-box" class="hidden fixed inset-0 z-50">
        <div class="preview-box-content shadow rounded bg-white relative z-50" id="ProductPreviewApp">
        </div>
        <div onclick="closePreview()" class="fixed inset-0 bg-black opacity-25 z-10"></div>
    </div>
    <div class="menu-mobile hidden lg-g:hidden fixed inset-0 z-50" id="menu-mobile" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="bg-white w-64 h-full overflow-auto relative z-30">

            <div class="p-2">
                <a href="/">
                    <img <?= imageAttrs(getSettingKey('logo'), '(min-width: 890px) 200px, 80px') ?> alt="<?= getSettingKey('company') ?>" loading="lazy" />
                </a>
            </div>
            <form action="<?= url_to("products.search") ?>" role="search" class="p-2 flex gap-2">
                <input type="search" name="q" placeholder="Tìm kiếm" aria-label="Tìm kiếm sản phẩm" class="border rounded px-2 h-10 w-full min-w-0" />
                <button aria-label="Tìm kiếm" class="w-10 h-10 shrink-0 text-xl text-gray-500 border rounded"><?= icon('search', 'inline') ?></button>
            </form>
            <ul class="w-64 mt-1">

                <li class="px-2 py-1.5 border-b">
                    <button type="button" class="w-full flex items-center justify-between" id="toggle-menu-ct-mobile" aria-expanded="false">
                        <span class="text-base font-medium">Sản phẩm</span>
                        <span class="show-more-ct-mobile" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </button>
                    <ul class="menu-ct-mobile mt-1.5 pl-2 hidden">
                        <?php foreach (getInitCategory() as $ct_root) : ?>
                        <li class="ct-1 py-1.5 li-parent">
                            <div class="flex justify-between items-center">
                                <a href="<?= url_to('categories.show',  $ct_root->slug) ?>">
                                    <span><?= $ct_root->name ?></span>

                                </a>
                                <?php if (count($ct_root->childrens) > 0) : ?>
                                <button type="button" class="show-ct-child-mobile p-2 -my-2" aria-expanded="false" aria-label="Mở danh mục con <?= plainEsc($ct_root->name) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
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
                <div>
                    <span class="text-gray-500">Văn phòng đại diện: </span>
                    <span><?= getSettingKey('address', false) ?></span>
                </div>
                <p>
                    <span class="text-gray-500">Điện thoại:</span>
                    <span><?= phoneLinks(getSettingKey('phone')) ?></span>
                </p>
                <p>
                    <span class="text-gray-500">Hỗ trợ bán hàng:</span>
                    <span class="">
                        <?= phoneLinks(getSettingKey('phone_sale')) ?>
                    </span>
                </p>
                <p>
                    <span class="text-gray-500">Hỗ trợ kỹ thuật:</span>
                    <span class="">
                        <?= phoneLinks(getSettingKey('phone_technique')) ?>
                    </span>
                </p>

                <p>
                    <span class="text-gray-500">Email: </span>
                    <span><?= emailLink(getSettingKey('email')) ?></span>
                </p>
            </div>
        </div>
        <div onclick="closeMenu()" class="fixed inset-0 bg-black opacity-25 z-10" aria-hidden="true"></div>
    </div>

    <?= $this->include('layouts/support') ?>
</body>

</html>