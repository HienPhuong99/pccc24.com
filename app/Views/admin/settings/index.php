<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/settings') ?>">Cài đặt</a></li>
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên cài đặt</th>
            <th>Nội dung</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($settings as $key => $setting) : ?>

            <tr id="item-<?= $setting->id ?>">
                <td class="text-center"><?= $key + 1 ?></td>
                <td>
                    <?= esc($setting->setting_label) ?>
                </td>

                <td class="imgsetting">
                    <?= settingValue($setting->setting_value) ?>
                </td>

                <td class="text-center">
                    <a href="<?= url_to('Admin\SettingController::edit', $setting->id) ?>" class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    <style>
    .imgsetting img {
        max-width: 400px;
    }
    </style>
</div>
<?= $this->endSection() ?>