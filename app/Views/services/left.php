<div class="border-tab"></div>
<div class="flex justify-between items-center">
    <div class="w-full">
        <label class="popular-label popular-label-icon w-full">
            <i class="bx bx-cog"></i>
            <span class="text">
                Dịch vụ
            </span>
        </label>
    </div>
</div>
<div class="mb-5 border p-2">
    <?php foreach (serviceType() as $serviceType) : ?>
        <a class="w-full flex gap-2 my-3" href="<?= url_to("services.category", $serviceType->slug) ?>">
            <span class="limit-line limit-line-4 text-base">
                <?= $serviceType->name ?>
            </span>
        </a>
    <?php endforeach ?>
</div>