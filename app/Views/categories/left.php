<?= $this->include('categories/category_menu') ?>
<div class="mt-8  md:block xs-s:hidden">
    <div class="border-tab"></div>
    <div class="flex justify-between items-center mb-2">
        <div class="w-full">
            <label class="popular-label popular-label-icon w-full">
                <i class="bx bxs-hot"></i>
                <span class="text">
                    Sản phẩm nổi bật
                </span>
            </label>
        </div>
    </div>
    <div>
        <?php foreach ($products_popular as $ph) : ?>
            <a class="w-full flex gap-2 mb-5" href="<?= url_to('products.show',  $ph->slug,  $ph->id) ?>">
                <div class="min-w-[120px] w-[120px] border rounded">
                    <img class="w-full max-h-full rounded" src="<?= imagePath($ph->image_url) ?>" alt="<?= $ph->name ?>" />
                </div>
                <div class="">
                    <div class="limit-line limit-line-3 text-base mb-2">
                        <?= $ph->name ?>
                    </div>
                    <div class="text-base text-amber-600">
                        <?php if ($ph->price > 0) : ?>
                            <span>
                                <?= priceFormat($ph->price) ?>đ
                            </span>
                        <?php else : ?>
                            <span>Liên hệ</span>
                        <?php endif ?>
                    </div>
                </div>
            </a>
        <?php endforeach ?>
    </div>
</div>