<div class="border-tab"></div>
<div class="flex justify-between items-center">
    <div class="w-full">
        <label class="popular-label popular-label-icon w-full">
            <i class="bx bx-cog"></i>
            <span class="text">
                <?= $page_type->name ?>
            </span>
        </label>
    </div>
</div>
<div class="mb-5 border p-2">
    <?php foreach ($pages as $page) : ?>
        <a class="w-full flex gap-2 my-3" href="<?= !empty($page->url) ? $page->url : url_to("pages.show", $page->slug) ?>">
            <span class="limit-line limit-line-4 text-base">
                <?= $page->name ?>
            </span>
        </a>
    <?php endforeach ?>
</div>