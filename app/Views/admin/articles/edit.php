<?= $this->extend('layouts/admin') ?>
<?= $this->section('search') ?>
<div>

</div>
<?= $this->endSection() ?>

<?= $this->section('actions') ?>
<?= $this->include('admin/articles/top') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url_to('admin/articles') ?>">Tin tức</a></li>
        <li class="breadcrumb-item">Chỉnh sửa</li>
    </ul>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tin tức</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= route_to('Admin\ArticleController::update', $article->id) ?>" enctype="multipart/form-data"
        method="POST" class="formAjax">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="card-body">
            <div class="form-group">
                <label for="name">
                    Tên tin tức
                </label>
                <input type="text" name="name" class="form-control required" id="name" placeholder="Nhập tên"
                    value="<?= esc($article->name) ?>">
            </div>

            <div class="form-group">
                <label for="name">
                    Tiêu đề
                </label>
                <input type="text" name="title" class="form-control required" id="title" placeholder="Nhập tiêu đề"
                    value="<?= esc($article->title) ?>">
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control required" id="description"
                    placeholder="Mô tả nhỏ"><?= esc($article->description) ?></textarea>
            </div>
            <div class="form-group">
                <label for="canonical_url">Canonical URL <small class="text-muted">(để trống = tự trỏ chính URL bài viết)</small></label>
                <input type="text" name="canonical_url" class="form-control" id="canonical_url"
                    placeholder="https://pccc24.com/..."
                    value="<?= esc($article->canonical_url ?? '') ?>">
            </div>
            <div class="form-group row">
                <div class="col-md-6">
                    <label for="meta_robots_index">Meta Robots Index</label>
                    <select name="meta_robots_index" id="meta_robots_index" class="form-control">
                        <option value="index" <?= (!isset($article->meta_robots_index) || $article->meta_robots_index == 'index') ? 'selected' : '' ?>>Index</option>
                        <option value="noindex" <?= (isset($article->meta_robots_index) && $article->meta_robots_index == 'noindex') ? 'selected' : '' ?>>NoIndex</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="meta_robots_follow">Meta Robots Follow</label>
                    <select name="meta_robots_follow" id="meta_robots_follow" class="form-control">
                        <option value="follow" <?= (!isset($article->meta_robots_follow) || $article->meta_robots_follow == 'follow') ? 'selected' : '' ?>>Follow</option>
                        <option value="nofollow" <?= (isset($article->meta_robots_follow) && $article->meta_robots_follow == 'nofollow') ? 'selected' : '' ?>>NoFollow</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Tin nổi bật</label>
                <input type="checkbox" name="popular" <?= $article->popular ? "checked" : "" ?> />
            </div>
            <div class="form-group">
                <div class="grid">
                    <label for="exampleInputFile">Hình ảnh</label>
                    <input type="file" class="upload-file" id="exampleInputFile" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="mt-2">
                    <?php if ($article->image_url) : ?>
                    <img style="max-width:400px" src="<?= imagePath($article->image_url) ?>" class="preview">
                    <?php else : ?>
                    <img style="max-width:400px" src="/images/no-image.png" class="preview">
                    <?php endif ?>

                </div>
            </div>
            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" class="form-control required editor" id="content"
                    placeholder="Nội dung"><?= esc($article->content) ?></textarea>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>