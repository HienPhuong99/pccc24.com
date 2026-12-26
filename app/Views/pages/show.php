<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= plainEsc($page->title ?: $page->name) ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags($page->title ?: $page->name, $page->description, $page->image_url, 'website', [breadcrumbLd([$page_type->name => url_to('pages.category', $page_type->slug), $page->name => current_url()])], $page->content) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('pages/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="crumb-box sm:flex xs-s:grid gap-4 justify-between items-center">
            <ul class="crumb">
                <li>
                    <a href="/">
                        Trang chủ
                    </a>
                </li>
                <li>
                    <a href="<?= url_to('pages.category', $page_type->slug) ?>">
                        <?= $page_type->name ?>
                    </a>
                </li>
            </ul>
        </div>

        <style>
        /* Ép chết MỌI THÀNH PHẦN trong bảng về màu nền #f8fafc */
        .content-body figure.table,
        .content-body table,
        .content-body table tbody,
        .content-body table tr,
        .content-body table td,
        .content-body table th,
        .content-body table p,
        .content-body table span,
        .content-body table strong,
        .content-body table b {
            background-color: #f8fafc !important;
            background: #f8fafc !important;
        }
        </style>

        <div class="content-body mt-2">
            <h1 class="text-2xl mb-4 font-medium"><?= $page->name ?></h1>
            <?= $page->content ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>