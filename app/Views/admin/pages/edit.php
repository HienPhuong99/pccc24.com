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
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Thông tin công ty</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= url_to('Admin\PageController::update', $page->id) ?>" enctype="multipart/form-data" method="POST"
        class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên thông tin
                </label>
                <input type="text" required name="name" class="form-control" id="name" placeholder="Nhập tên"
                    value="<?= esc($page->name) ?>">
            </div>

            <div class="form-group">
                <label for="name">
                    Tiêu đề
                </label>
                <input type="text" name="title" class="form-control required" id="title" placeholder="Nhập tiêu đề"
                    value="<?= esc($page->title) ?>">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <input type="text" name="description" class="form-control" id="description" placeholder="Mô tả nhỏ"
                    value="<?= esc($page->description) ?>">
            </div>

            <div class="form-group">
                <label>Danh mục </label>
                <select name="page_type_id" id="page_type_id" class="required form-control">
                    <option value="">--Chọn--</option>
                    <?php foreach ($page_types as $parent) : ?>
                    <option value="<?= $parent->id ?>" <?= $page->page_type_id == $parent->id ? 'selected' : '' ?>>
                        <?= esc($parent->name) ?>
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
                    <?php if ($page->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($page->image_url) ?>" class="preview">
                    <?php else : ?>
                    <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>
                </div>
            </div>
            <div class="form-group">
                <label>Trang web(Nếu không có nội dung sẽ link đến địa chỉ trang web)</label>
                <textarea name="url" class="form-control" id="url" placeholder="Trang web"><?= esc($page->url) ?></textarea>
            </div>
            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required editor" id="content"
                    placeholder="Nội dung"><?= esc($page->content) ?></textarea>
            </div>

        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>