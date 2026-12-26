<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/supports/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/supports') ?>">Bộ phận hỗ trợ</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên</th>
            <th>Loại</th>
            <th>Nội dung</th>
            <th class="w150 text-center">Thao tác</th>
        </tr>

        <?php foreach ($supports as $key => $support) : ?>

            <tr id="item-<?= $support->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($support->name) ?>
                </td>
                <td>
                    <?= esc($support->support_type) ?>

                </td>
                <td><?= esc(strip_tags((string) $support->content)) ?></td>

                <td class="text-center">
                    <a href="<?= url_to('Admin\SupportController::edit', $support->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\SupportController::delete', $support->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>
<?= $this->endSection() ?>