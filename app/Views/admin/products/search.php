<form action="<?= url_to('admin/products') ?>" method="GET" class="flex mr-3">
    <div>
        <input placeholder="Tìm kiếm sản phẩm" name="q" value="<?= esc($query ?? '') ?>" />
    </div>

    <button class="btn btn-primary btn-sm">
        <i class="bx bx-search"></i>
    </button>
</form>