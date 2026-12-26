<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<?= $this->include('admin/products/search') ?>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/products/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/products') ?>">Sản phẩm</a></li>
    </ul>
</div>
<div class="mt-3">
    <div class="paginate-container">

    </div>
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên sản phẩm</th>
            <th>Hình ảnh</th>
            <th>Giá</th>
            <th>Danh mục</th>
            <th>Mô tả</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($products as $key => $product) : ?>

            <tr id="item-<?= $product->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($product->name) ?>
                </td>
                <td>
                    <?php if ($product->image_url) { ?>
                        <img src="<?= imagePath($product->image_url) ?>" class="image-small">
                    <?php } ?>
                </td>
                <td><?= esc($product->price) ?></td>
                <td>
                    <a href="<?= url_to('admin/products') . "?category_id=" . $product->category_id ?>">
                        <?= esc($product->category_name) ?>
                    </a>
                </td>
                <td></td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\ProductController::edit', $product->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\ProductController::delete', $product->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>