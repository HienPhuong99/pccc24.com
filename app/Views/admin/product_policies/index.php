<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/product_policies/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/product-policies') ?>">Chính sách sản phẩm</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th>Hình ảnh</th>
            <th>Mô tả</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($product_policies as $key => $product_policy) : ?>

            <tr id="item-<?= $product_policy->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>

                <td>
                    <?php if ($product_policy->image_url) { ?>
                        <img src="<?= imagePath($product_policy->image_url) ?>" class="image-small">
                    <?php } ?>
                </td>
                <td><?= esc(strip_tags((string) $product_policy->content)) ?></td>

                <td class="text-center">
                    <a href="<?= url_to('Admin\ProductPolicyController::edit', $product_policy->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\ProductPolicyController::delete', $product_policy->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>
<?= $this->endSection() ?>