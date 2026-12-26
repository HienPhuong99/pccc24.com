<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/categories/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/categories') ?>">Danh mục sản phẩm</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Danh mục sản phẩm</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/categories') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên Danh mục
                </label>
                <input type="text" required name="name" class="form-control" id="name" placeholder="Nhập tên">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <input type="text" name="description" class="form-control" id="description" placeholder="Mô tả nhỏ">
            </div>
<!-- Thêm  -->
            <div class="form-group">
                <label for="content">Bài viết nhóm mặt hàng</label>
                <textarea name="content" class="form-control editor" id="content" rows="10"></textarea>
            </div>

            <div class="form-group">
                <label>Danh mục cha</label>
                <select name="parent_id" id="parent_id" class="form-control">
                    <option value="">--Chọn--</option>
                    <?php foreach ($categories as $category) : ?>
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
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>

<script>
    // Ép TinyMCE đồng bộ dữ liệu xuống textarea trước khi formAjax submit
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('.formAjax');
        if(form) {
            form.addEventListener('submit', function() {
                if (typeof tinymce !== 'undefined') {
                    tinymce.triggerSave();
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>