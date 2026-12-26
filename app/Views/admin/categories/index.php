<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/categories/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mt-3">
    <div class="paginate-container">

    </div>
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên Danh mục</th>
            <th>Hình ảnh</th>
            <th>Mô tả</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($categories as $key => $category) : ?>

            <tr id="item-<?= $category->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <a href="<?= url_to('admin/categories') . "?parent_id=" . $category->id ?>">
                        <?= esc($category->name) ?>
                    </a>
                </td>
                <td>
                    <?php if ($category->image_url) { ?>
                        <img src="<?= imagePath($category->image_url) ?>" class="image-small">
                    <?php } ?>
                </td>
                <td><?= esc(strip_tags((string) $category->description)) ?></td>
                <td><?= $category->created_at ?></td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\CategoryController::edit', $category->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\CategoryController::delete', $category->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container">

    </div>
</div>
<?= $this->endSection() ?>