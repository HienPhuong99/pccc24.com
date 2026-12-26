<?= $this->extend('layouts/admin') ?>


<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/settings') ?>">Cài đặt</a></li>
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Cài đặt</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= url_to('Admin\SettingController::update', $setting->id) ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">

            <div class="form-group">
                <label for="name">
                    Setting Label
                </label>
                <input type="text" name="setting_label" class="form-control required" id="setting_label" value="<?= esc($setting->setting_label) ?>">
                <input type="hidden" name="setting_key" value="<?= esc($setting->setting_key) ?>">
            </div>
            <div class="form-group">
                <label>Setting Value</label>
                <textarea name="setting_value" class="form-control required <?= $setting->is_html == 1 ? "editor" : "" ?>" id="setting_value"><?= esc($setting->setting_value) ?></textarea>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>