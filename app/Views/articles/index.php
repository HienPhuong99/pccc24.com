<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= "Tin tức phòng cháy chữa cháy" ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags('Tin tức phòng cháy chữa cháy', 'Quy định PCCC, cách chọn, kiểm tra và sử dụng bình chữa cháy, kinh nghiệm thi công PCCC nhà xưởng từ Hoàng Quân Phát.', null, 'website', [breadcrumbLd(['Tin tức' => url_to('articles.index')]), rowListLd('Tin tức', $articles, 'articles.show')]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('articles/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="crumb-box flex h-10 justify-between items-center">
            <ul class="crumb">
                <li>
                    <a href="/">
                        Trang chủ
                    </a>
                </li>
                <li>
                    <a href="<?= url_to('articles.index') ?>">
                        <h1>Tin tức</h1>
                    </a>
                </li>
            </ul>
        </div>

        <div class="content-body mt-2">
            <?php foreach ($articles as $i => $article) : ?>
            <div data-hien class="anh-phong sm:flex xs-s:grid gap-5 mt-4 sm:mb-10 xs-s:mb-5 xs-s:border-b sm:border-none xs-s:pb-5 sm:pb-0">
                <a href="<?= url_to('articles.show', $article->slug, $article->id) ?>"
                    class="sm:w-40 xs-s:w-full min-w-[10rem] rounded overflow-hidden" tabindex="-1" aria-hidden="true">

                    <?php if ($article->image_url) : ?>
                    <img <?= imageAttrs($article->image_url, '(min-width: 640px) 160px, 100vw') ?> <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?> alt="<?= plainEsc($article->name) ?>" class="h-full w-full rounded object-cover">
                    <?php else : ?>
                    <div class="w-full h-24 rounded bg-slate-100 md:block xs-s:hidden"></div>
                    <?php endif ?>


                </a>
                <div>
                    <a href="<?= url_to('articles.show', $article->slug, $article->id) ?>">
                        <h2 class="text-base font-medium mb-3"><?= $article->name ?></h2>
                    </a>
                    <div class="text-sm text-gray-500">
                        <?= $article->description ?>
                    </div>
                </div>
            </div>
            <?php endforeach ?>
            <div class="paginate-container mt-5">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>