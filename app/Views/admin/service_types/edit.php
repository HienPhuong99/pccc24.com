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
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Loại dịch vụ</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\ServiceTypeController::update', $service_type->id) ?>"
        enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên loại dịch vụ
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên"
                    value="<?= esc($service_type->name) ?>">
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description"
                    placeholder="Mô tả nhỏ"><?= esc($service_type->description) ?></textarea>
            </div>
            <div class="form-group">
                <label for="enabled">Trạng thái</label>
                <select name="enabled" id="enabled" class="form-control required">
                    <option value="1" <?= $service_type->enabled ? 'selected' : '' ?>>Hiện</option>
                    <option value="0" <?= !$service_type->enabled ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sorted">
                    Thứ tự
                </label>
                <input type="number" name="sorted" class="form-control required" id="sorted" placeholder="Nhập thứ tự"
                    value="<?= $service_type->sorted ?>">
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Lưu</button>
            </div>
    </form>
</div>
<?= $this->endSection() ?>