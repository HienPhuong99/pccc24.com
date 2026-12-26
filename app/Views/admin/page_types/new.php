<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/page_types/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/page-types') ?>">Danh mục thông tin</a></li>
        <li class="breadcrumb-item">Thêm mới</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Danh mục thông tin</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('admin/page-types') ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>

        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên danh mục (<span>*</span>)
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên">
            </div>

            <div class="form-group">
                <label for="name">
                    Loại danh mục (<span>*</span>)
                </label>
                <select class="form-control required" name="category">
                    <option value="">Chọn loại</option>
                    <?php foreach (pageTypeCategory() as $k => $type) : ?>
                    <option value="<?=$k?>"><?=$type?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label for="name">
                    Vị trí (<span>*</span>)
                </label>
                <select class="form-control required" name="position">
                    <option value="">Chọn vị trí</option>
                    <option value="1">Menu chính</option>
                    <option value="2">Footer</option>
                </select>
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description"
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