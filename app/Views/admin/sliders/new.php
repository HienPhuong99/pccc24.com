<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/sliders/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/sliders') ?>">Slide hình</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Slide hình</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/sliders') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên">
            </div>
            <div class="form-group">
                <label for="name">
                    Url
                </label>
                <input type="text" name="url" class="form-control" id="url" placeholder="Nhập url">
            </div>

            <div class="form-group required">
                <label>Vị trí </label>
                <select name="position" class="required form-control" id="position">
                    <!-- <option value="">Chọn</option> -->
                    <option value="1">
                        Trang chủ
                    </option>
                    <!-- <option value="2">
                        Trang con
                    </option> -->
                </select>
            </div>
            <div class="form-group">
                <div class="grid">
                    <label for="image">Hình ảnh</label>
                    <input type="file" class="upload-file required" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <img style="max-width:800px" src="/images/no-image.png" class="preview">
                </div>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>