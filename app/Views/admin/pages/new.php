<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/pages/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/pages') ?>">Thông tin công ty</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Thông tin công ty</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/pages') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên thông tin
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên">
            </div>
            <div class="form-group">
                <label for="name">
                    Tiêu đề
                </label>
                <input type="text" name="title" class="form-control required" id="title" placeholder="Nhập tiêu đề">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description" placeholder="Mô tả nhỏ"></textarea>
            </div>

            <div class="form-group required" id="parent_id">
                <label>Danh mục </label>
                <select name="page_type_id" class="required form-control" id="page_type_id">
                    <option value="">Chọn danh mục</option>
                    <?php foreach ($page_types as $category) : ?>
                        <option value="<?= $category->id ?>">
                            <?= esc($category->name) ?>
                        </option>
                    <?php endforeach ?>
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
                <label>Trang web(Nếu không có nội dung sẽ link đến địa chỉ trang web)</label>
                <textarea name="url" class="form-control" id="url" placeholder="Trang web"></textarea>
            </div>
            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required editor" id="content" placeholder="Nội dung"></textarea>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>