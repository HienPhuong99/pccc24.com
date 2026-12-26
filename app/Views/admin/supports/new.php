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
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Hỗ trợ</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/supports') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên">
            </div>

            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required" id="content"
                    placeholder="Số điện thoại/email/zalo..."></textarea>
            </div>

            <div class="form-group required" id="parent_id">
                <label>Loại</label>
                <select class="form-control" name="support_type">
                    <option value="">Chọn</option>
                    <option value="phone">Điện thoại</option>
                    <option value="zalo">Zalo</option>
                    <option value="mail">Email</option>
                    <option value="messenger">Messenger</option>
                </select>
            </div>
            <div class="form-group">
                <label for="name">
                    Sắp xếp
                </label>
                <input type="number" name="sorted" class="form-control" id="sorted">
            </div>
            <!-- <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <img style="max-width:800px" src="/images/no-image.png" class="preview">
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