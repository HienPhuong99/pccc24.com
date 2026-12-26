<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/products/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/products') ?>">Sản phẩm</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Sản phẩm</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/products') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên sản phẩm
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
                <label for="price">
                    Giá
                </label>
                <input type="text" name="price" class="form-control" id="price" placeholder="Nhập giá sản phẩm">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description" placeholder="Mô tả nhỏ"></textarea>
            </div>

            <div class="form-group required" id="parent_id">
                <label>Danh mục sản phẩm</label>
                <div id="category-select-dropdown" data-props='{"object_name": "product"}'></div>
            </div>
            <div class="form-group">
                <label for="sorted">
                    Sắp xếp
                </label>
                <input type="number" min="1" name="sorted" class="form-control" id="sorted" placeholder="Nhập số thứ tự (1, 2, 3...)" value="999">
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