<?php /** Ô sản phẩm dùng chung cho trang chủ, danh mục, tìm kiếm */ ?>
<div class="rounded h-[312px] pt-2 bg-white shadow relative itemProduct">
    <a class="w-full" href="<?= url_to('products.show', $item->slug, $item->id) ?>">
        <div class="h-44 w-full mx-auto flex items-center justify-center">
            <img class="h-full !w-auto max-w-full object-contain" <?= imageAttrs($item->image_url, '(min-width: 1000px) 230px, (min-width: 680px) 30vw, 45vw') ?> alt="<?= plainEsc($item->name) ?>" <?= empty($eager) ? 'loading="lazy"' : 'fetchpriority="high"' ?> />
        </div>
        <div class="grid gap-1 text-center px-2 mt-3">
            <span class="limit-line limit-line-3 h-[72px] text-base">
                <?= $item->name ?>
            </span>
            <span class="text-base text-amber-600">
                <?= $item->price > 0 ? priceFormat($item->price) . 'đ' : 'Liên hệ' ?>
            </span>
        </div>
    </a>
    <?php if ($preview) : ?>
    <div class="absolute z-10 previewProduct">
        <button type="button" onclick="previewProduct(<?= (int) $item->id ?>)" aria-label="Xem nhanh <?= plainEsc($item->name) ?>"
            class="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </button>
    </div>
    <?php endif ?>
</div>
