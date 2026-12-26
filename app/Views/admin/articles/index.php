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
    </ul>
</div>
<div class="mt-3">
    <table class="table table-layout-fixed" cellpadding="0" cellspacing="0">
        <tr>
            <th class="w50">No</th>
            <th class="text-left">Tên tin tức</th>
            <th>Hình ảnh</th>
            <th>Mô tả</th>
            <th>Ngày tạo</th>
            <th class="w150">Thao tác</th>
        </tr>

        <?php foreach ($articles as $key => $article) : ?>

        <tr id="item-<?= $article->id ?>">
            <td class="text-center"><?= $key + 1 ?></td>
            <td>
                <?= esc($article->name) ?>
            </td>
            <td>
                <?php if ($article->image_url) { ?>
                <img src="<?= imagePath($article->image_url) ?>" class="image-small">
                <?php } ?>
            </td>
            <td><?= esc(strip_tags((string) $article->description)) ?></td>
            <td>
                <?= $article->created_at ?>
            </td>
            <td class="text-center">
                <a href="<?= url_to('Admin\ArticleController::edit', $article->id) ?>"
                    class="btn btn-success btn-sm mt-1 mb-1" data-turbolinks="false">Sửa</a>
                <a href="<?= url_to('Admin\ArticleController::delete', $article->id) ?>"
                    class="btn btn-danger destroy-item-resource btn-sm mt-1 mb-1">Xóa</a>
            </td>
        </tr>
        <?php endforeach ?>
    </table>
    <div class="paginate-container">
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>