<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/service-types') ?>">Loại dịch vụ</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Loại dịch vụ</th>
            <th>Mô tả</th>
            <th>Ẩn/hiện</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($service_types as $key => $service_type) : ?>

            <tr id="item-<?= $service_type->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($service_type->name) ?>
                </td>

                <td><?= esc(strip_tags((string) $service_type->description)) ?></td>
                <td class="text-center">
                    <?php if ($service_type->enabled) : ?>
                        <span class="badge badge-success">Hiện</span>
                    <?php else : ?>
                        <span class="badge badge-secondary">Ẩn</span>
                    <?php endif ?>
                </td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\ServiceTypeController::edit', $service_type->id) ?>"
                        class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>

                </td>
            </tr>
        <?php endforeach ?>
    </table>

</div>
<?= $this->endSection() ?>