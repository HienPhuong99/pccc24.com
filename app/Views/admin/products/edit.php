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
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Sản phẩm</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\ProductController::update', $product->id) ?>" enctype="multipart/form-data"
        method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên sản phẩm
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên"
                    value="<?= esc($product->name) ?>">
            </div>
            <div class="form-group">
                <label for="name">
                    Tiêu đề
                </label>
                <input type="text" name="title" class="form-control required" id="title" placeholder="Nhập tiêu đề"
                    value="<?= esc($product->title) ?>">
            </div>
            <div class="form-group">
                <label for="price">
                    Giá
                </label>
                <input type="text" name="price" class="form-control" id="price" placeholder="Nhập giá sản phẩm"
                    value="<?= esc($product->price ?? "") ?>">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description"
                    placeholder="Mô tả nhỏ"><?= esc($product->description) ?></textarea>
            </div>

            <div class="form-group required" id="parent_id">
                <label>Danh mục sản phẩm</label>
                <div id="category-select-dropdown"
                    data-props='{"object_name": "product", "category_id": "<?= $product->category_id ?>" }'></div>
            </div>

            <div class="form-group">
                <label for="sorted">Sắp xếp</label>
                <input type="number" min="1" name="sorted" class="form-control" id="sorted" placeholder="Nhập số thứ tự (1, 2, 3...)"
                    value="<?= isset($product) ? ($product->sorted ?? '999') : '999' ?>">
            </div>
            
            <div class="form-group">
                <label>Sản phẩm nổi bật</label>
                <input type="checkbox" name="popular" <?= $product->popular ? "checked" : "" ?> />
            </div>
            <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <?php if ($product->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($product->image_url) ?>" class="preview">
                    <?php else : ?>
                    <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>

                </div>
            </div>
            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required editor" id="content"
                    placeholder="Nội dung"><?= esc($product->content) ?></textarea>
            </div>

            <div class="form-group">
                <label>Chính sách sản phẩm</label>
                <div id="ProductPolicyProduct" data-props='{ "product_id": "<?= $product->id ?>"}'></div>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>

</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            Thuộc tính
        </h3>
    </div>
    <div class="p-3">
        <div id="ProductProperty" data-props='{ "product_id": "<?= $product->id ?>" }'>
        </div>
    </div>
</div>
<?= $this->endSection() ?>