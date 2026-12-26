<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<?= $this->include('admin/photos/search') ?>
<?= $this->endSection() ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/photos/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/photos') ?>">Hình ảnh</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th>Hình ảnh</th>
            <th class="text-left">Tên hình</th>
            <th>Copy</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($photos as $key => $photo) : ?>

            <tr id="item-<?= $photo->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>

                <td>
                    <?php if ($photo->image_url) { ?>
                        <img src="<?= imagePath($photo->image_url) ?>" class="image-small">
                    <?php } ?>
                </td>
                <td>
                    <?= esc($photo->name) ?>
                </td>
                <td>
                    <span onclick="copyClipboard(this)" class="tooltip-clipboard text-lg cursor-pointer hover:text-slate-400 mr-1" data-value="<?= imagePath($photo->image_url) ?>">
                        <i class='bx bx-copy'></i>
                    </span>
                </td>
                <td>
                    <?= $photo->created_at ?>
                </td>
                <td class="text-center">
                    <a href="<?= url_to('Admin\PhotoController::delete', $photo->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>