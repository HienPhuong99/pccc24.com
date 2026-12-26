<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/services/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/services') ?>">Dịch vụ</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên dịch vụ</th>
            <th>Hình ảnh</th>
            <th>Mô tả</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($services as $key => $service) : ?>

            <tr id="item-<?= $service->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($service->name) ?>
                </td>
                <td>
                    <?php if ($service->image_url) { ?>
                        <img src="<?= imagePath($service->image_url) ?>" class="image-small">
                    <?php } ?>
                </td>
                <td><?= esc(strip_tags((string) $service->description)) ?></td>
                <td>
                    <?= $service->created_at ?>
                </td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\ServiceController::edit', $service->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\ServiceController::delete', $service->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>