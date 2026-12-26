<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/policies/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/policies') ?>">Giới thiệu - Chính sách</a></li>
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Giới thiệu - Chính sách</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\PolicyController::update', $policy->id) ?>" enctype="multipart/form-data"
        method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên"
                    value="<?= esc($policy->name) ?>">
            </div>


            <div class="form-group">
                <label for="name">
                    Sắp xếp
                </label>
                <input type="number" name="sorted" class="form-control" id="sorted" value="<?= $policy->sorted ?>">
            </div>
            <div class="form-group">
                <label for="name">
                    Vị trí
                </label>
                <select class="form-control" id="position" name="position">
                    <option value="1" <?= $policy->position == 1 ? "selected" : "" ?>>Giới thiệu - Chính sách</option>
                    <option value="2" <?= $policy->position == 2 ? "selected" : "" ?>>Slide phụ</option>
                </select>
            </div>
            <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <?php if ($policy->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($policy->image_url) ?>" class="preview">
                    <?php else : ?>
                    <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>

                </div>
            </div>
            <div class="form-group">
                <label>Url</label>
                <textarea name="url" class="form-control" id="url"
                    placeholder="Trang web"><?= esc($policy->url) ?></textarea>
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="editor-mini form-control required" id="description"
                    placeholder="Mô tả nhỏ"><?= esc($policy->description) ?></textarea>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>