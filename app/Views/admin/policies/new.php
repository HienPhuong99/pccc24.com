<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/policies/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/policies') ?>">Giới thiệu - Chính sách</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tin tức</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/policies') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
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
                    Vị trí
                </label>
                <select class="form-control" id="position" name="position">
                    <option value="1">Giới thiệu - Chính sách</option>
                    <option value="2">Slide phụ</option>
                </select>
            </div>
            <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <img style="max-width:800px" src="/images/no-image.png" class="preview">
                </div>
            </div>
            <div class="form-group">
                <label>Url</label>
                <textarea name="url" class="form-control" id="url" placeholder="Trang web"></textarea>
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="editor-mini form-control required" id="description"
                    placeholder="Mô tả nhỏ"></textarea>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>