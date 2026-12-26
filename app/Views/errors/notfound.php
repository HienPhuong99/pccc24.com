<?= $this->extend('layouts/app') ?>
<?= $this->section('page_title') ?>
Không tìm thấy trang
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex justify-center gap-10 mt-4">
    <div class="border rounded p-3 flex items-center text-red-pccc text-xl text-center">
        <?= icon('error', 'mr-2') ?>
        <h1>Không tìm thấy dữ liệu</h1>
    </div>
</div>

<?= $this->endSection() ?>