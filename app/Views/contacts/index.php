<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
Liên hệ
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
                Liên hệ
            </li>
        </ul>
    </div>
</div>
<div class="flex">
    <div class="w-[460px] min-w-[460px]">
        <b class="text-lg text-gray-800"><?= getSettingKey('company') ?></b>
        <p>Địa chỉ: <span class="adr"><?= getSettingKey('address', false) ?></span></p>
        <p>Điện thoại: <span class="tel"><?= getSettingKey('phone') ?></span></p>
        <p>Email: <span class="email"><?= getSettingKey('email') ?></span></p>
        <p>Website: <a class="url fn" href="http://pccc24.com">http://pccc24.com</a></p>
        <p>GPKD: <span class="tel"><?= getSettingKey('gpkd') ?></span></p>

    </div>
    <div class="w-full"></div>
</div>
<?= $this->endSection() ?>