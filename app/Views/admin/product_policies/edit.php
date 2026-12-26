<?= $this->extend('layouts/admin') ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/product_policies/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/product-policies') ?>">Chính sách sản phẩm</a></li>
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Chính sách sản phẩm</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\ProductPolicyController::update', $product_policy->id) ?>"
        enctype="multipart/form-data" method="POST" class="formAjax">
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">




            <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <?php if ($product_policy->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($product_policy->image_url) ?>" class="preview">
                    <?php else : ?>
                    <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>

                </div>
            </div>
            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required editor" id="content"
                    placeholder="Nội dung"><?= esc($product_policy->content) ?></textarea>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>