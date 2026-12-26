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
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Danh mục thông tin</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\PageTypeController::update', $page_type->id) ?>" enctype="multipart/form-data" method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên danh mục (<span>*</span>)
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên" value="<?= esc($page_type->name) ?>">
            </div>
            <div class="form-group">
                <label for="name">
                    Loại danh mục (<span>*</span>)
                </label>
                <select class="form-control required" name="category" id="category">
                    <option value="">Chọn loại</option>
                    <?php foreach (pageTypeCategory() as $k => $type) : ?>
                        <option value="<?= $k ?>" <?= $page_type->category == $k ? 'selected' : '' ?>><?= $type ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label for="name">
                    Vị trí (<span>*</span>)
                </label>
                <select class="form-control required" name="position" id="position">
                    <option value="">Chọn vị trí</option>
                    <option value="1" <?= $page_type->position == "1" ? 'selected' : '' ?>>Menu chính</option>
                    <option value="2" <?= $page_type->position == "2" ? 'selected' : '' ?>>Footer</option>
                    <option value="3" <?= $page_type->position == "3" ? 'selected' : '' ?>>Cả 2</option>
                </select>
            </div>
            <div class="form-group flex items-center">
                <label class="mb-0">Nổi bật</label>
                <input type="checkbox" name="popular" style="width:18px;height:18px;margin-left:6px" id="popular" <?= $page_type->popular == 1 ? "checked" : "" ?>>
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description" placeholder="Mô tả nhỏ"><?= esc($page_type->description) ?></textarea>
            </div>
            <div class="form-group">
                <label for="name">
                    Sắp xếp
                </label>
                <input type="number" name="sorted" class="form-control required" id="sorted" value="<?= $page_type->sorted ?>">
            </div>

        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>