<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= !empty($service->title) ? $service->title : $service->name ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<meta name="description" content="<?= $service->description ?>" />
<meta property="og:title" content="<?= $service->title ?>" />
<meta property="og:url" content="<?= url_to('services.show', $service->slug, $service->id) ?>" />
<meta property="og:description" content="<?= $service->description ?>" />
<?php if ($service->image_url) { ?>
    <meta property="og:image" content="<?= imagePath($service->image_url) ?>">
<?php } ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Event snippet for Người liên hệ conversion page --> 
 
 <script>
 gtag('event', 'conversion', {'send_to': 'AW-17975864228/_paGCOL60P8bEKTXx_tC'}); 
 </script>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('services/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="crumb-box sm:flex xs-s:grid gap-4 justify-between items-center">
            <ul class="crumb">
                <li>
                    <a href="/">
                        Trang chủ
                    </a>
                </li>
                <li>
                    <a href="<?= url_to('services.index') ?>">
                        Dịch vụ
                    </a>
                </li>
                <?php if (isset($service_type)) : ?>
                    <li>
                        <a href="<?= url_to('services.category', $service_type->slug) ?>">
                            <?= $service_type->name ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
            <span class="text-sm text-gray-500"><?= timeString($service->created_at) ?></span>
        </div>

        <div class="content-body mt-2">
            <h1 class="text-2xl mb-4 font-medium"><?= $service->name ?></h1>
            <?= $service->content ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>