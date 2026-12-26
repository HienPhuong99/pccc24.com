<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= plainEsc($category->name) ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags($category->name, $category->description, $category->image_url, 'website', [
    breadcrumbLd(($parent ? [$parent->name => url_to('categories.show', $parent->slug)] : []) + [$category->name => url_to('categories.show', $category->slug)]),
    productListLd($category->name, $products),
], $category->content) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('categories/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="mt-1 flex items-center justify-between">
            <h1 class="text-2xl"><?= $category->name ?></h1>

            <div class="flex gap-3">
                <div class="SortSearch" data-props='{ "sorted": "<?= $sorted ?>"}'>
                </div>
            </div>
        </div>

        <div class="content-body mt-2">
            <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-3 xs-s:grid-cols-2 gap-5 mt-5">
                <?php foreach ($products as $product) : ?>
                    <?= view('products/card', ['item' => $product, 'preview' => true]) ?>
                <?php endforeach ?>
            </div>

            <div class="paginate-container mt-8 mb-6">
                <?= $pager->links() ?>
            </div>

            <?php if (!empty($category->content)) : ?>
                <div class="mt-4 mb-5 bg-slate-50 text-justify">    
                    <?= $category->content ?>
                </div>
            <?php endif ?>

        </div> </div> </div> <?= $this->endSection() ?>