<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= plainEsc($article->title ?: $article->name) ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags($article->title ?: $article->name, $article->description, $article->image_url, 'article', [
    breadcrumbLd(['Tin tức' => url_to('articles.index'), $article->name => current_url()]),
    articleLd($article),
], $article->content) ?>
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
            <?= contentHtml($article->content) ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>