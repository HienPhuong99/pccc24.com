<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= !empty($article->title) ? $article->title : $article->name ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<meta name="description" content="<?= $article->description ?>" />
<meta property="og:type" content="article" />
<meta property="og:title" content="<?= isset($article->title) && $article->title ? $article->title : $article->name ?>" />
<meta property="og:url" content="<?= url_to('articles.show', $article->slug, $article->id) ?>" />
<meta property="og:description" content="<?= $article->description ?>" />
<?php if ($article->image_url) { ?>
    <meta property="og:image" content="<?= imagePath($article->image_url) ?>">
<?php } ?>
<?php
$tz = new DateTimeZone('Asia/Ho_Chi_Minh');
$publishedDate = new DateTime($article->created_at, $tz);
$modifiedDate = new DateTime($article->updated_at ?? $article->created_at, $tz);
$headline = preg_replace('/\s+/', ' ', trim($article->name ?? ''));
$description = preg_replace('/\s+/', ' ', trim($article->description ?? ''));
?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": <?= json_encode($headline, JSON_UNESCAPED_UNICODE) ?>,
    "description": <?= json_encode($description, JSON_UNESCAPED_UNICODE) ?>,
    "image": <?= json_encode($article->image_url ? imagePath($article->image_url) : base_url('images/no-image.png'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
    "datePublished": "<?= $publishedDate->format('c') ?>",
    "dateModified": "<?= $modifiedDate->format('c') ?>",
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?= url_to('articles.show', $article->slug, $article->id) ?>"
    },
    "author": {
        "@type": "Person",
        "name": "Nguyễn Phú Toàn",
        "url": "<?= base_url('pages/tac-gia-nguyen-phu-toan') ?>"
    },
    "publisher": {
        "@type": "Organization",
        "name": "PCCC24",
        "logo": {
            "@type": "ImageObject",
            "url": "<?= getSettingKey('logo') ? getSettingKey('logo') : base_url('images/logo.png') ?>"
        }
    }
}
</script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    /* Ép tất cả các bảng trong bài viết Tin tức thành màu xám nhạt */
    .content-body table, 
    .content-body table * {
        background-color: #f8fafc !important; 
    }
</style>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('articles/left') ?>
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
                    <a href="<?= url_to('articles.index') ?>">
                        Tin tức
                    </a>
                </li>

            </ul>
            <span class="text-sm text-gray-500"><?= timeString($article->created_at) ?></span>
        </div>

        <div class="content-body mt-2">
            <h1 class="text-2xl mb-4 font-medium"><?= $article->name ?></h1>
            <?= $article->content ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>