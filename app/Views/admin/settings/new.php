<?= $this->extend('layouts/admin') ?>


<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/settings') ?>">Cài đặt</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Cài đặt</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/settings') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Setting Key
                </label>
                <input type="text" name="setting_key" class="form-control required" id="setting_key">
            </div>
            <div class="form-group">
                <label for="name">
                    Setting Label
                </label>
                <input type="text" name="setting_label" class="form-control required" id="setting_label">
            </div>

            <div class="form-group">
                <label>Setting Value</label>
                <textarea name="setting_value" class="form-control required" id="setting_value"></textarea>
            </div>

            <div class="form-group flex items-center">
                <label class="mb-0">HTML</label>
                <input type="checkbox" name="is_html" style="width:18px;height:18px;margin-left:6px" id="is_html">
            </div>
            <!-- <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required" id="content" placeholder="Nội dung"></textarea>
            </div> -->
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>