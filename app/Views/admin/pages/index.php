<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<?= $this->include('admin/pages/search') ?>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/pages/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/pages') ?>">Thông tin công ty</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên thông tin</th>
            <th>Danh mục</th>
            <th>Mô tả</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($pages as $key => $page) : ?>

            <tr id="item-<?= $page->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($page->name) ?>
                </td>
                <td>
                    <?= esc($page->category_name) ?>
                </td>
                <td><?= esc(strip_tags((string) $page->description)) ?></td>
                <td>
                    <?= $page->created_at ?>
                </td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\PageController::edit', $page->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\PageController::delete', $page->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>