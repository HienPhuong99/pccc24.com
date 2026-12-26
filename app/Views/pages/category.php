<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
<?= isset($page_type) ? $page_type->name : "Dịch vụ phòng cháy chữa cháy" ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex gap-10 mt-4">
    <div class="left-content md:block xs-s:hidden">
        <?= $this->include('pages/left') ?>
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
                    <a href="<?= url_to('pages.category', $page_type->slug) ?>">
                        <?= $page_type->name ?>
                    </a>
                </li>
            </ul>
        </div>

        <div class="content-body mt-2">
            <div class="grid gap-4">
                <?php foreach ($pages as $page) : ?>
                <div>
                    <a href="<?= url_to('pages.show', $page->slug) ?>">
                        <h2 class="text-base font-medium mb-3"><?= $page->name ?></h2>
                    </a>
                    <div class="text-sm text-gray-500">
                        <?= $page->description ?>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
            <div class="paginate-container mt-5">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>