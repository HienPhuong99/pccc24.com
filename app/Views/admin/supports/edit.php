<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/supports/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/supports') ?>">Bộ phận hỗ trợ</a></li>
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Hỗ trợ</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\SupportController::update', $support->id) ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên
                </label>
                <input type="text" name="name" value="<?= esc($support->name) ?>" class="form-control required" id="name" placeholder="Nhập tên">
            </div>

            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required" id="content" placeholder="Số điện thoại/email/zalo..."><?= esc($support->content) ?></textarea>
            </div>

            <div class="form-group required" id="parent_id">
                <label>Loại</label>
                <select class="form-control" name="support_type">
                    <option value="">Chọn</option>
                    <option value="phone" <?= $support->support_type == "phone" ? "selected" : "" ?>>Điện thoại</option>
                    <option value="zalo" <?= $support->support_type == "zalo" ? "selected" : "" ?>>Zalo</option>
                    <option value="mail" <?= $support->support_type == "mail" ? "selected" : "" ?>>Email</option>
                    <option value="messenger" <?= $support->support_type == "messenger" ? "selected" : "" ?>>Messenger
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label for="name">
                    Sắp xếp
                </label>
                <input type="number" name="sorted" class="form-control" id="sorted" value="<?= $support->sorted ?>">
            </div>
            <!-- <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <?php if ($support->image_url) : ?>
                        <img style="max-width:400px" src="<?= imagePath($support->image_url) ?>" class="preview">
                    <?php else : ?>
                        <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>
                </div>
            </div> -->

        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>