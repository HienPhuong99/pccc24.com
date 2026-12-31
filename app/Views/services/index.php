<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= isset($service_type) ? plainEsc($service_type->name) : "Dịch vụ phòng cháy chữa cháy" ?>
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags($service_type->name ?? 'Dịch vụ phòng cháy chữa cháy', $service_type->description ?? '', null, 'website', [
    breadcrumbLd(['Dịch vụ' => url_to('services.index')] + (isset($service_type) ? [$service_type->name => url_to('services.category', $service_type->slug)] : [])),
    rowListLd($service_type->name ?? 'Dịch vụ', $services, 'services.show'),
], listText($service_type->name ?? 'Dịch vụ phòng cháy chữa cháy', $services)) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('services/left') ?>
    </div>
    <div class="right-content w-full">
        <div class="crumb-box flex h-10 justify-between items-center">
            <ul class="crumb">
                <li>
                    <a href="/">
                        Trang chủ
                    </a>
                </li>
                <li>
                    <a href="<?= url_to('services.index') ?>">
                        <?= isset($service_type) ? 'Dịch vụ' : '<h1>Dịch vụ</h1>' ?>
                    </a>
                </li>
                <?php if (isset($service_type)) : ?>
                    <li>
                        <h1><?= $service_type->name ?></h1>
                    </li>
                <?php endif ?>
            </ul>
        </div>

        <div class="content-body mt-2">
            <?php foreach ($services as $i => $service) : ?>
                <div data-hien class="anh-phong sm:flex xs-s:grid gap-5 mt-4 sm:mb-10 xs-s:mb-5 xs-s:border-b sm:border-none xs-s:pb-5 sm:pb-0">
                    <a href="<?= url_to('services.show', $service->slug, $service->id) ?>"
                        class="sm:w-40 xs-s:w-full min-w-[10rem] rounded overflow-hidden" tabindex="-1" aria-hidden="true">
                        <?php if ($service->image_url) : ?>
                            <img <?= imageAttrs($service->image_url, '(min-width: 640px) 160px, 100vw') ?> <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?> alt="<?= plainEsc($service->name) ?>" class="h-full w-full rounded object-cover">
                        <?php else : ?>
                            <div class="w-full h-24 rounded bg-slate-100 md:block xs-s:hidden"></div>
                        <?php endif ?>
                    </a>
                    <div>
                        <a href="<?= url_to('services.show', $service->slug, $service->id) ?>">
                            <h2 class="text-base font-medium mb-3"><?= $service->name ?></h2>
                        </a>
                        <div class="text-sm text-gray-500">
                            <?= $service->description ?>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
            <div class="paginate-container mt-5">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>