<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= plainEsc($category->name) ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags($category->name, $category->description, $category->image_url, 'website', [
    breadcrumbLd(($parent ? [$parent->name => url_to('categories.show', $parent->slug)] : []) + [$category->name => url_to('categories.show', $category->slug)]),
    productListLd($category->name, $products),
], $category->content ?: listText($category->name, $products)) ?>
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
                <?php $sorts = [5 => 'Mặc định', 1 => 'A -> Z', 2 => 'Z -> A', 3 => 'Giá tăng dần', 4 => 'Giá giảm dần'] ?>
                <div class="SortSearch relative">
                    <button type="button" aria-label="Sắp xếp theo: <?= $sorts[$sorted] ?? $sorts[5] ?>" aria-expanded="false" class="flex gap-2 cursor-pointer items-center justify-between">
                        <span class="sm:block xs-s:hidden">Sắp xếp theo:</span>
                        <span class="sm:block xs-s:hidden"><?= esc($sorts[$sorted] ?? $sorts[5]) ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="sm:h-5 sm:w-5 xs-s:h-6 xs-s:w-6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                        </svg>
                    </button>
                    <div class="sort-box absolute right-0 z-20 top-8 hidden">
                        <div class="relative p-3 w-36 z-20 bg-white rounded shadow">
                            <?php foreach ($sorts as $id => $name) : ?>
                            <button type="button" data-sort="<?= $id ?>" class="block w-full text-left py-1 cursor-pointer hover:text-sky-500"><?= esc($name) ?></button>
                            <?php endforeach ?>
                        </div>
                        <div class="sort-close fixed inset-0 bg-black opacity-0 z-10"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-body mt-2">
            <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-3 xs-s:grid-cols-2 gap-5 mt-5">
                <?php foreach ($products as $i => $product) : ?>
                    <?= view('products/card', ['item' => $product, 'preview' => true, 'eager' => $i < 2]) ?>
                <?php endforeach ?>
            </div>

            <div class="paginate-container mt-8 mb-6">
                <?= $pager->links() ?>
            </div>

            <?php if (!empty($category->content)) : ?>
                <div class="mt-4 mb-5 bg-slate-50 text-justify">    
                    <?= contentHtml($category->content, false) ?>
                </div>
            <?php endif ?>

        </div> </div> </div> <?= $this->endSection() ?>