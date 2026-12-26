<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= getSettingKey('site_title') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="">
    <div class="flex mt-2">
        <div class="border mr-2 hidden lg-g:block lg-g:w-1/5 rounded bg-white">
            <ul class="dropdown-menu">
                <?php foreach (getInitCategory() as $ct_root) : ?>
                    <li class="dropdown-submenu nav-item-lv2">
                        <a class="af1" href="<?= url_to('categories.show',  $ct_root->slug) ?>">
                            <span><?= $ct_root->name ?></span>
                            <?php if (count($ct_root->childrens) > 0) : ?>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            <?php endif ?>
                        </a>
                        <?php if (count($ct_root->childrens) > 0) : ?>
                            <ul class="dropdown-menu w-64 bg-white shadow rounded border-2 border-orange-400">
                                <?php foreach ($ct_root->childrens as $ct_child) : ?>
                                    <li>
                                        <a class="af2" href="<?= url_to('categories.show',  $ct_child->slug) ?>">
                                            <?= $ct_child->name ?>
                                        </a>
                                    </li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
        <div class="main-slider w-full lg-g:w-4/5">
            <div class="sliders owl-carousel owl-theme owl-has-dot" id="sliders">
                <?php foreach ($sliders as $slider) : ?>
                    <img src="<?= imagePath($slider->image_url) ?>" class="ad-slider">
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>


<?php if (count($policies) > 0) : ?>
    <div class="footer-slide">
        <div class="md:py-10 p-4 xs-s:py-5">
            <div class="mx-auto">
                <div class="owl-carousel owl-theme owl-has-dot" id="service-sliders">
                    <?php foreach ($policies as $policy) : ?>
                        <?php if ($policy->url) : ?>
                            <a href="<?= $policy->url ?>" class="flex items-center gap-4">
                                <div class="!w-12 min-w-[3rem]">
                                    <img src="<?= imagePath($policy->image_url) ?>" alt="<?= $policy->name ?>" class="w-12">
                                </div>
                                <div>
                                    <p class="text-lg text-gray-800 uppercase"><?= $policy->name ?></p>
                                    <p class="text-gray-600"><?= $policy->description ?></p>
                                </div>
                            </a>
                        <?php else : ?>
                            <div class="flex items-center gap-4">
                                <div class="!w-12 min-w-[3rem]">
                                    <img src="<?= imagePath($policy->image_url) ?>" alt="<?= $policy->name ?>" class="w-12">
                                </div>
                                <div>
                                    <p class="text-lg text-gray-800 uppercase"><?= $policy->name ?></p>
                                    <div class="text-gray-600"><?= $policy->description  ?></div>
                                </div>
                            </div>
                        <?php endif ?>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>

<?php endif ?>
<?php if (count($sliders2) > 0) : ?>
    <div class="text-center">
        <h2 class="text-purple-900 md:text-[30px] xs-s:text-2xl">
            Dịch vụ nổi bật
        </h2>
    </div>

    <div class="">
        <div class="md:py-10 md:p-4 xs-s:p-0 xs-s:py-5">
            <div class="mx-auto">
                <div class="home-support flex flex-wrap justify-evenly md:gap-6 xs-s:gap-3">
                    <?php foreach ($sliders2 as $ct2) : ?>

                        <a href="<?= $ct2->url ?>" class="flex-1 grid items-start justify-center gap-2">
                            <div
                                class="bg-violet-200 lg:w-[150px] lg:h-[150px] md:w-[120px] xs-s:w-[100px] md:h-[120px] xs-s:h-[100px] xs:w-[110px] xs:h-[110px] support-images rounded-full relative overflow-hidden flex items-center justify-center mx-auto">
                                <img src="<?= imagePath($ct2->image_url) ?>" alt="<?= $ct2->name ?>"
                                    class="max-w-[100%]  object-contain">
                                <span><?= $ct2->description ?></span>
                            </div>
                            <div class="text-center">
                                <p class="md:text-base xs-s:text-sm text-gray-800 uppercase"><?= $ct2->name ?></p>

                            </div>
                        </a>

                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>

<?php endif ?>


<div class="mx-auto">
    <?php foreach ($categoriesHome as $key => $categoryHome) : ?>
        <div class="category-collection-slider mt-8">
            <div class="border-tab"></div>
            <div class="flex justify-between items-center">
                <div>
                    <label class="popular-label btn-style">
                        <a href="<?= url_to('categories.show', $categoryHome->slug) ?>" class="text">
                            <h1><?= $categoryHome->name ?></h1>
                        </a>
                        <span></span>
                    </label>
                </div>
            </div>
            <div class="mt-3 SLIDER-PRODUCT-CT owl-carousel owl-theme">
                <?php foreach ($categoryHome->products as $product) : ?>
                    <div class="rounded h-72 pt-2 bg-white shadow relative itemProduct">
                        <a class="w-full" href="<?= url_to('products.show', $product->slug, $product->id) ?>">
                            <div class="h-44 w-full mx-auto flex items-center justify-center">
                                <img src="<?= imagePath($product->image_url) ?>" class="h-full !w-auto" />

                            </div>
                            <div class="grid gap-1 text-center px-2 mt-3">
                                <span class="limit-line limit-line-2 h-12 text-base">
                                    <?= $product->name ?>
                                </span>
                                <span class="text-base text-amber-600">
                                    <?php if ($product->price > 0) : ?>
                                        <span>
                                            <?= priceFormat($product->price) ?>đ
                                        </span>
                                    <?php else : ?>
                                        <span>Liên hệ</span>
                                    <?php endif ?>
                                </span>
                            </div>
                        </a>
                        <div class="absolute z-10 previewProduct">
                            <div class="flex gap-3 items-center justify-center">
                                <span onclick="previewProduct(<?= $product->id ?>)"
                                    class="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <span onclick="addCart(<?= $product->id ?>)"
                                    class="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                    </svg>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

    <?php endforeach ?>
</div>
<div class="mx-auto mt-10">
    <div class="border-tab"></div>
    <div class="flex justify-between items-center">
        <div>
            <label class="popular-label btn-style">
                <a href="<?= url_to('articles.index') ?>" class="text">
                    Tin tức
                </a>
                <span></span>
            </label>
        </div>
        <div>
            <ul class="flex gap-3 mr-20">

            </ul>
        </div>
    </div>
    <div class="grid md:grid-cols-4 xs-s:grid-cols-2 gap-6 mt-5">
        <?php foreach ($articles as $article) : ?>
            <a href="<?= url_to('articles.show', $article->slug, $article->id) ?>" class="col-span-1 grid">
                <div class="md:h-48 xs-s:h-32">
                    <?php if ($article->image_url) : ?>
                        <img src="<?= imagePath($article->image_url) ?>" width="600" height="400" alt="<?= $article->name ?>" class="h-full w-full object-cover">
                    <?php endif ?>
                </div>
                <h2 class="mt-4 limit-line limit-line-2 h-[50px] text-blue text-base font-medium">
                    <?= $article->name ?>
                </h2>
                <div class="limit-line limit-line-2 text-sm text-gray-500">
                    <?= $article->description ?>
                </div>
            </a>
        <?php endforeach ?>
    </div>
</div>
<?= $this->endSection() ?>