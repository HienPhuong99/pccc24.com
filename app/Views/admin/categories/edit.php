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
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Danh mục sản phẩm</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= url_to('Admin\CategoryController::update', $category->id) ?>" enctype="multipart/form-data"
        method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên Danh mục
                </label>
                <input type="text" required name="name" class="form-control" id="name" placeholder="Nhập tên"
                    value="<?= esc($category->name) ?>">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <input type="text" name="description" class="form-control" id="description" placeholder="Mô tả nhỏ"
                    value="<?= esc($category->description) ?>">
            </div>
<!-- Thêm  -->  
            <div class="form-group">
                <label for="content">Bài viết nhóm mặt hàng</label>
                <textarea name="content" class="form-control editor" id="content" rows="10"> <?= esc($category->content) ?> </textarea>
            </div>

            <div class="form-group">
                <label>Danh mục cha</label>
                <select name="parent_id" id="parent_id" class="form-control">
                    <option value="">--Chọn--</option>
                    <?php foreach ($categories as $parent) : ?>
                    <option value="<?= $parent->id ?>" <?= $category->parent_id == $parent->id ? 'selected' : '' ?>>
                        <?= esc($parent->name) ?>
                    </option>
                    <?php endforeach ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Sắp xếp (Menu dọc)</label>
                <input type="number" name="sorted" class="form-control" id="sorted"
                    value="<?= $category->sorted ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label>Sắp xếp (Trang chủ)</label>
                <input type="number" name="home_sorted" class="form-control" id="home_sorted"
                    value="<?= $category->home_sorted ?? '' ?>" placeholder="Nhập số thứ tự ngoài trang chủ">
            </div>

            <div class="form-group">
                <label>Nổi bật</label>
                <input type="checkbox" name="popular" style="width:18px;height:18px;margin-left:6px" id="popular"
                    <?= $category->popular == 1 ? "checked" : "" ?>>
            </div>
            <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <?php if ($category->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($category->image_url) ?>" class="preview">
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
<?php if ($has_children == 0) : ?>
<!-- <div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            Thuộc tính
        </h3>
    </div>
    <div class="p-3" id="CategoryPropertyApp" data-props='{"category_id": "<?= $category->id ?>"}'>

    </div>
</div> -->
<?php endif ?>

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