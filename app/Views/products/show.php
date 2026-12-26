<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= $product->title ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<meta name="description" content="<?= $product->description ?>" />
<meta property="og:title" content="<?= $product->title ?>" />
<meta property="og:url" content="<?= url_to('products.show', $product->slug, $product->id) ?>" />
<meta property="og:description" content="<?= $product->description ?>" />
<?php if ($product->image_url) { ?>
<meta property="og:image" content="<?= imagePath($product->image_url) ?>">
<?php } ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    /* Ép tất cả các bảng trong khu vực nội dung thành màu xám nhạt */
    .content-body table, 
    .content-body table * {
        background-color: #f8fafc !important; 
    }
</style>
<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('categories/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="crumb-box flex h-10 items-center">
            <ul class="crumb">
                <li>
                    <a href="/">
                        Trang chủ
                    </a>
                </li>
                <?php if ($category->parent) : ?>
                <li>
                    <a href="<?= url_to('categories.show', $category->parent->slug) ?>">
                        <?= $category->parent->name ?>
                    </a>
                </li>
                <?php endif ?>

                <li>
                    <a href="<?= url_to('categories.show', $category->slug) ?>">
                        <?= $category->name ?>
                    </a>
                </li>
            </ul>
        </div>

        <div class="grid md:grid-cols-4 xs-s:grid-cols-1 mt-4">
            <div class="col-span-2">
                <div class="md:pr-5 xs-s:pr-0">
                    <div class="max-h-[360px] flex items-center justify-center bg-white relative rounded shadow">
                        <img data-id="lightbox-<?= $product->id ?>" src="<?= imagePath($product->image_url) ?>"
                            alt="<?= $product->name ?>" class="img-product-responsive max-h-[360px] lightbox"
                            data-href="<?= imagePath($product->image_url) ?>">

                    </div>

                </div>
            </div>
            <div class="col-span-2 md:mt-0 xs-s:mt-5">
                <h1 class="text-2xl"><?= $product->name ?></h1>
                <div class="my-3">
                    <span class="text-2xl text-red-600">
                        <?php if ($product->price > 0) : ?>
                        <span>
                            <?= priceFormat($product->price) ?>đ
                        </span>
                        <?php else : ?>
                        <span>Liên hệ</span>
                        <?php endif ?>
                    </span>
                </div>
                <div class="my-3">
                    <?php if (count($properties) > 0) : ?>
                    <table class="mb-3 product-property-table">
                        <?php foreach ($properties as $property) : ?>
                        <tr>
                            <td><?= $property->name ?></td>
                            <td><?= $property->content ?></td>
                        </tr>
                        <?php endforeach ?>
                    </table>
                    <?php endif ?>
                    <!-- <form class="formAjax" action="<?= url_to('v1.carts.store') ?>" method="POST">

                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                        <div class="flex gap-3 quantity-box">
                            <span>Số lượng:</span>
                            <span class="qty-down rounded cursor-pointer border hover:bg-slate-100 p-2 w-8 h-8 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"></path>
                                </svg>
                            </span>
                            <input type="text" name="quantity" class="quantity border rounded w-20 text-center" value="1">
                            <span class="qty-up rounded cursor-pointer border hover:bg-slate-100 p-2 w-8 h-8 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15">
                                    </path>
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4">
                            <button class="cursor-pointer hover:bg-violet-400 bg-violet-500 text-white text-lg justify-center items-center w-64 flex py-1 rounded btn-cart-show">
                                Thêm vào giỏ hàng
                            </button>
                        </div>
                    </form> -->
                    <div class="flex items-center gap-1">
                        <span class="text-base text-gray-600">Hỗ trợ bán hàng</span>
                        <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                            <?= getSettingKey('phone_sale') ?>
                        </span>
                    </div>
                    <div class="mt-2 flex items-center gap-1">
                        <span class="text-base text-gray-600">Hỗ trợ kỹ thuật</span>
                        <span class="lg:text-xl md:text-lg xs-s:text-base text-red-pccc">
                            <?= getSettingKey('phone_technique') ?>
                        </span>
                    </div>
                </div>
                <?php if (count($product_policies) > 0) : ?>
                <div class="product-policy my-5 p-4 rounded bg-white-100">
                    <?php foreach ($product_policies as $product_policy) : ?>
                    <div class="flex items-center gap-2 my-2">
                        <img src="<?= imagePath($product_policy->image_url) ?>" class="w-8 h-8" />
                        <?= $product_policy->content ?>
                    </div>
                    <?php endforeach ?>
                </div>
                <?php endif ?>

                <div class="mt-5 flex gap-4 items-center social">
                    <span>Chia sẻ:</span>
                    <a class="mr-3"
                        href="http://www.facebook.com/sharer.php?u=<?= url_to('products.show', $product->slug, $product->id) ?>"
                        target="_blank" title="Share Facebook" rel="nofollow">
                        <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                            <rect fill="#1877f2" height="512" rx="15%" width="512" />
                            <path
                                d="m355.6 330 11.4-74h-71v-48c0-20.2 9.9-40 41.7-40h32.3v-63s-29.3-5-57.3-5c-58.5 0-96.7 35.4-96.7 99.6v56.4h-65v74h65v182h80v-182z"
                                fill="#fff" />
                        </svg>

                    </a>

                    <a class="mr-3"
                        href="https://twitter.com/share?url=<?= url_to('products.show', $product->slug, $product->id) ?>"
                        target="_blank" title="Share Twitter" rel="nofollow">
                        <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                            <rect fill="#1da1f2" height="512" rx="15%" width="512" />
                            <path
                                d="m437 152a72 72 0 0 1 -40 12 72 72 0 0 0 32-40 72 72 0 0 1 -45 17 72 72 0 0 0 -122 65 200 200 0 0 1 -145-74 72 72 0 0 0 22 94 72 72 0 0 1 -32-7 72 72 0 0 0 56 69 72 72 0 0 1 -32 1 72 72 0 0 0 67 50 200 200 0 0 1 -105 29 200 200 0 0 0 309-179 200 200 0 0 0 35-37"
                                fill="#fff" />
                        </svg>
                    </a>

                    <a class="mr-3"
                        href="https://www.linkedin.com/sharing/share-offsite/?url=<?= url_to('products.show', $product->slug, $product->id) ?>"
                        target="_blank" title="Share Linkedin" rel="nofollow">
                        <svg viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="m116 3h-104a8.91 8.91 0 0 0 -9 8.8v104.42a8.91 8.91 0 0 0 9 8.78h104a8.93 8.93 0 0 0 9-8.81v-104.42a8.93 8.93 0 0 0 -9-8.77z"
                                fill="#0076b2" />
                            <g fill="#fff">
                                <path
                                    d="m21.06 48.73h18.11v58.27h-18.11zm9.06-29a10.5 10.5 0 1 1 -10.5 10.49 10.5 10.5 0 0 1 10.5-10.49" />
                                <path
                                    d="m50.53 48.73h17.36v8h.24c2.42-4.58 8.32-9.41 17.13-9.41 18.34-.04 21.74 12.03 21.74 27.68v32h-18.11v-28.35c0-6.75-.12-15.44-9.41-15.44s-10.87 7.36-10.87 15v28.79h-18.08z" />
                            </g>
                        </svg>
                    </a>

                </div>
            </div>
        </div>

        <div class="mt-5 border-t pt-4">
            <h2 class="text-2xl">Thông tin sản phẩm</h2>
            <div class="content-body">
                <?= $product->content ?>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function($) {
    $('.lightbox').each(function() {
        $(this).lightbox({
            target: $(this).data('id')
        });
    })
});
</script>
<?= $this->endSection() ?>