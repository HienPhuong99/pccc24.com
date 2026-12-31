<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
Sản phẩm phòng cháy chữa cháy
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags('Sản phẩm phòng cháy chữa cháy', 'Bình chữa cháy, vòi, máy bơm, thiết bị báo cháy, đèn thoát hiểm và dụng cụ bảo hộ PCCC. Bán sỉ và lẻ tại Hoàng Quân Phát, gọi 0982765114.', null, 'website', [breadcrumbLd(['Sản phẩm' => url_to('products.index')]), productListLd('Sản phẩm', $products)]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('categories/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="mt-1 flex items-center justify-between">
            <h1 class="text-2xl">Sản phẩm</h1>


        </div>

        <div class="content-body mt-2">
            <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-3 xs-s:grid-cols-2 gap-5 mt-5">
                <?php foreach ($products as $i => $product) : ?>
                <?= view('products/card', ['item' => $product, 'preview' => true, 'eager' => $i < 2]) ?>
                <?php endforeach ?>
            </div>
            <div class="paginate-container mt-5">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>