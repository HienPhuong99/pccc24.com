<form action="<?= url_to('admin/pages') ?>" method="GET" class="flex mr-3">
    <div>
        <input placeholder="Tìm kiếm tin" name="q" value="<?= esc($query ?? '') ?>" />
    </div>
    <select class="p-1 rounded" name="category">
        <option value="">Chọn loại</option>
        <?php foreach (pageTypeCategory() as $k => $type) : ?>
            <option value="<?= $k ?>" <?= $category == $k ? "selected" : "" ?>><?= $type ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-primary btn-sm">
        <i class="bx bx-search"></i>
    </button>
</form>