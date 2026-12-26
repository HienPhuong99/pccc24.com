<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/policies/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/policies') ?>">Giới thiệu - Chính sách</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên</th>
            <th>Hình ảnh</th>
            <th>Mô tả</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($policies as $key => $policy) : ?>

        <tr id="item-<?= $policy->id ?>">
            <td class="text-center"><?= $key + 1 ?></td>
            <td>
                <?= esc($policy->name) ?>
            </td>
            <td>
                <?php if ($policy->image_url) { ?>
                <img src="<?= imagePath($policy->image_url) ?>" class="image-small">
                <?php } ?>
            </td>
            <td><?= esc(strip_tags((string) $policy->description)) ?></td>
            <td>
                <?= $policy->created_at ?>
            </td>
            <td class="text-center">
                <a href="<?= url_to('Admin\PolicyController::edit', $policy->id) ?>"
                    class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                <a href="<?= url_to('Admin\PolicyController::delete', $policy->id) ?>"
                    class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
            </td>
        </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container mt-3"><?= $pager->links() ?></div>

</div>
<?= $this->endSection() ?>