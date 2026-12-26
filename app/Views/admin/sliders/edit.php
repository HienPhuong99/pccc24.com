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
    <form action="<?= route_to('Admin\SliderController::update', $slider->id) ?>" enctype="multipart/form-data"
        method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên
                </label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Nhập tên"
                    value="<?= esc($slider->name) ?>">
            </div>
            <div class="form-group">
                <label for="name">
                    Url
                </label>
                <input type="text" name="url" class="form-control" id="url" placeholder="Nhập url"
                    value="<?= esc($slider->url) ?>">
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
                    <?php if ($slider->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($slider->image_url) ?>" class="preview">
                    <?php else : ?>
                    <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>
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