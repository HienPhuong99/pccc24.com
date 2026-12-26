<form action="<?= url_to('admin/photos') ?>" method="GET" class="flex mr-3">
    <div>
        <input placeholder="Tìm kiếm hình ảnh" name="q" value="<?= esc($query ?? '') ?>" />
    </div>

    <button class="btn btn-primary btn-sm">
        <i class="bx bx-search"></i>
    </button>
</form>