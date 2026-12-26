<?= $this->extend('layouts/admin') ?>
<?= $this->section('actions') ?>
<?= $this->include('admin/sliders/top') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/sliders') ?>">Slide hình</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Hình</th>
            <th>Tên</th>
            <th>Url</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($sliders as $key => $slider) : ?>

            <tr id="item-<?= $slider->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?php if ($slider->image_url) { ?>
                        <img src="<?= imagePath($slider->image_url) ?>" class="image-small">
                    <?php } ?>
                </td>
                <td>
                    <?= esc($slider->name) ?>
                </td>
                <td><?= esc($slider->url) ?></td>

                <td class="text-center">
                    <a href="<?= url_to('Admin\SliderController::edit', $slider->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                    <a href="<?= url_to('Admin\SliderController::delete', $slider->id) ?>" class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container mt-3"><?= $pager->links() ?></div>

</div>
<?= $this->endSection() ?>