<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/page_types/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/page-types') ?>">Danh mục thông tin</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên danh mục</th>
            <th>Mô tả</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($page_types as $key => $page_type) : ?>

            <tr id="item-<?= $page_type->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($page_type->name) ?>
                </td>

                <td><?= esc(strip_tags((string) $page_type->description)) ?></td>
                <td>
                    <?= $page_type->created_at ?>
                </td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\PageTypeController::edit', $page_type->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\PageTypeController::delete', $page_type->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>
<?= $this->endSection() ?>