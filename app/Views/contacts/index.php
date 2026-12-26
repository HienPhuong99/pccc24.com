<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
Liên hệ
<?= $this->endSection() ?>

<?= $this->section('seo') ?>
<?= seoTags('Liên hệ', '', null, 'website', [breadcrumbLd(['Liên hệ' => current_url()]), ['@type' => 'ContactPage', 'name' => 'Liên hệ', 'url' => current_url(), 'about' => ['@id' => base_url('#doanh-nghiep')]]], 'Liên hệ ' . plain(getSettingKey('company', false)) . '. Điện thoại: ' . getSettingKey('phone', false) . '. Địa chỉ: ' . getSettingKey('address', false)) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mt-4">
    <div class="crumb-box flex h-10 items-center">
        <ul class="crumb">
            <li>
                <a href="/">
                    Trang chủ
                </a>
            </li>
            <li>
                <h1>Liên hệ</h1>
            </li>
        </ul>
    </div>
</div>
<div class="flex">
    <div class="w-full max-w-[460px]">
        <b class="text-lg text-gray-800"><?= getSettingKey('company') ?></b>
        <div>Địa chỉ: <span class="adr"><?= getSettingKey('address', false) ?></span></div>
        <p>Điện thoại: <span class="tel"><?= phoneLinks(getSettingKey('phone')) ?></span></p>
        <p>Email: <span class="email"><?= emailLink(getSettingKey('email')) ?></span></p>
        <p>Website: <a class="url fn" href="https://pccc24.com">http://pccc24.com</a></p>
        <p>GPKD: <span class="tel"><?= getSettingKey('gpkd') ?></span></p>

    </div>
</div>
<?= $this->endSection() ?>