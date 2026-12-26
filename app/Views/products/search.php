<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
Tìm kiếm sản phẩm <?= esc($query) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('categories/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="mt-1 flex items-center justify-between">
            <h1 class="text-2xl">Tìm kiếm sản phẩm: <?= esc($query) ?></h1>


        </div>

        <div class="content-body mt-2">
            <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-3 xs-s:grid-cols-2 gap-5 mt-5">
                <?php foreach ($products as $i => $product) : ?>
                <?= view('products/card', ['item' => $product, 'preview' => false, 'eager' => $i < 2]) ?>
                <?php endforeach ?>
            </div>
            <div class="paginate-container mt-5">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>