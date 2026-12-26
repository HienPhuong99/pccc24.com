<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
Tìm kiếm san phẩm <?= $query ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('categories/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="mt-1 flex items-center justify-between">
            <h1 class="text-2xl">Tìm kiếm sản phẩm: <?= $query ?></h1>


        </div>

        <div class="content-body mt-2">
            <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-3 xs-s:grid-cols-2 gap-5 mt-5">
                <?php foreach ($products as $product) : ?>
                <div class="rounded h-72 pt-2 bg-white shadow relative itemProduct">
                    <a class="w-full" href="<?= url_to('products.show', $product->slug, $product->id) ?>">
                        <div class="h-44 w-full mx-auto flex items-center justify-center">
                            <img class="h-full !w-auto" src="<?= imagePath($product->image_url) ?>" />

                        </div>
                        <div class="grid gap-1 text-center px-2 mt-3">
                            <span class="limit-line limit-line-2 h-12 text-base">
                                <?= $product->name ?>
                            </span>
                            <span class="text-base text-amber-600">
                                <?php if ($product->price > 0) : ?>
                                <span>
                                    <?= priceFormat($product->price) ?>đ
                                </span>
                                <?php else : ?>
                                <span>Liên hệ</span>
                                <?php endif ?>
                            </span>
                        </div>
                    </a>

                </div>
                <?php endforeach ?>
            </div>
            <div class="paginate-container mt-5">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>